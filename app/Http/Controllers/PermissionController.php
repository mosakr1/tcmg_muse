<?php

namespace App\Http\Controllers;

use App\Models\RolePermission;
use App\Models\User;
use App\Models\UserPermission;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PermissionController extends Controller
{
    private const MODULES = ['dashboard', 'contact', 'clients', 'cases', 'courts', 'tasks', 'hr', 'leaves', 'permissions', 'consultations', 'content', 'system', 'leaves_request', 'leaves_management'];
    private const ROLE_MAP = [
        'محامي' => 'lawyer', 'مستشار قانوني' => 'legal_consultant', 'موظف إداري' => 'admin_staff',
        'محاسب' => 'accountant', 'سكرتارية' => 'secretary',
    ];

    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403, 'إدارة الحسابات متاحة لمدير النظام فقط.');
        $usersQuery = User::with('permissionOverrides')->where('role', '!=', 'client');
        $activeBranch = \App\Support\BranchContext::current();
        if ($activeBranch !== \App\Support\BranchContext::ALL) {
            $usersQuery->where(function ($query) use ($activeBranch) {
                $query->where('role', 'admin')->orWhere('country', $activeBranch);
                if ($activeBranch === 'مصر') $query->orWhereNull('country');
            });
        }
        $roleFilter = request()->query('role');
        if (in_array($roleFilter, array_values(self::ROLE_MAP), true)) {
            $usersQuery->where('role', $roleFilter);
        }
        $permissionsList = $usersQuery->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")->orderBy('name')->get()->map(function (User $user) {
            $keys = $user->role === 'admin' ? self::MODULES : self::MODULES;
            $keys = array_values(array_filter($keys, fn ($module) => $user->canAccessModule($module)));
            return [
                'id' => $user->id, 'is_admin' => $user->role === 'admin', 'user' => $user->name, 'username' => $user->username, 'email' => $user->email, 'phone' => $user->phone, 'country' => $user->country ?? 'مصر',
                'role' => array_search($user->role, self::ROLE_MAP, true) ?: ($user->role === 'admin' ? 'مدير النظام' : $user->role),
                'status' => $user->is_active ? 'نشط' : 'غير نشط',
                'permissions' => count($keys) . ' صلاحية', 'permission_keys' => $keys,
            ];
        })->all();

        return view('permissions.index', [
            'permissionsList' => $permissionsList, 'permissionsTotal' => count($permissionsList),
            'countries' => ['مصر', 'السعودية', 'الإمارات'],
            'roles' => array_merge(array_keys(self::ROLE_MAP), ['مدير النظام']),
            'roleDefaultsByRole' => collect(self::ROLE_MAP)->mapWithKeys(fn ($role) => [$role => RolePermission::where('role', $role)->where('allowed', true)->pluck('module')->all()])->all(),
            'roleCodes' => self::ROLE_MAP,
            'statuses' => ['نشط', 'غير نشط'],
            'modules' => [
                ['key'=>'dashboard','label'=>'الصفحة الرئيسية'], ['key'=>'contact','label'=>'الاتصال'],
                ['key'=>'clients','label'=>'العملاء'], ['key'=>'cases','label'=>'القضايا'], ['key'=>'courts','label'=>'المحكمة'],
                ['key'=>'tasks','label'=>'المهام و الأعمال'], ['key'=>'hr','label'=>'الموارد البشرية'], ['key'=>'leaves_request','label'=>'طلب الإجازة ومتابعة طلباتي'], ['key'=>'leaves_management','label'=>'إدارة الإجازات (مراجعة وموافقة/رفض)'],
                ['key'=>'permissions','label'=>'صلاحيات الدخول'], ['key'=>'consultations','label'=>'الاستشارات القانونية'], ['key'=>'content','label'=>'محتوى الموقع'], ['key'=>'system','label'=>'النظام'],
            ],
        ]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403, 'إدارة الحسابات متاحة لمدير النظام فقط.');
        $data = $this->validated($request, true);
        if ($data['role'] === 'مدير النظام') {
            throw ValidationException::withMessages(['role' => 'لا يمكن إنشاء أكثر من حساب مدير نظام واحد.']);
        }
        $created = null;
        DB::transaction(function () use ($data, &$created) {
            $user = User::create([
                'name' => $data['name'], 'username' => $data['username'], 'email' => $data['email'],
                'password' => $data['password'], 'role' => $this->roleCode($data['role']),
                'country' => $data['country'] ?? null, 'phone' => $data['phone'] ?? null, 'is_active' => ($data['status'] ?? 'نشط') === 'نشط',
            ]);
            // Missing permissions means the account inherits its role defaults.
            if (array_key_exists('permissions', $data)) {
                $this->saveOverrides($user, $data['permissions'] ?? []);
            }
            $created = $user;
        });
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'id' => $created?->id, 'message' => 'تم إنشاء حساب الدخول وحفظ صلاحياته.']);
        }

        return redirect()->route('permissions.index')->with('status', 'تم إنشاء حساب الدخول وحفظ صلاحياته.');
    }

    public function update(Request $request, User $user)
    {
        abort_unless($request->user()->role === 'admin', 403, 'إدارة الحسابات متاحة لمدير النظام فقط.');
        abort_if($user->role === 'admin' && $request->user()->id !== $user->id, 403);
        $data = $this->validated($request, false, $user);
        $roleCode = $user->role === 'admin' ? 'admin' : $this->roleCode($data['role']);
        if ($user->role !== 'admin' && $roleCode === 'admin') {
            throw ValidationException::withMessages(['role' => 'لا يمكن ترقية حساب إلى مدير نظام.']);
        }
        DB::transaction(function () use ($user, $data, $roleCode) {
            $user->fill([
                'name' => $data['name'], 'username' => $data['username'], 'email' => $data['email'],
                'role' => $roleCode, 'country' => $data['country'] ?? null,
                'phone' => $data['phone'] ?? null, 'is_active' => ($data['status'] ?? 'نشط') === 'نشط',
            ]);
            if (!empty($data['password'] ?? null)) $user->password = $data['password'];
            $user->save();
            if ($user->role === 'admin') {
                // The admin always has full access; no overrides are stored for this account.
                UserPermission::where('user_id', $user->id)->delete();
            } elseif (array_key_exists('permissions', $data)) {
                $this->saveOverrides($user, $data['permissions'] ?? []);
            } else {
                // When the role changes without a custom selection, remove old overrides and inherit the new role defaults.
                UserPermission::where('user_id', $user->id)->delete();
            }
        });
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'id' => $user->id, 'message' => 'تم تحديث الحساب والصلاحيات.']);
        }

        return redirect()->route('permissions.index')->with('status', 'تم تحديث الحساب والصلاحيات.');
    }

    public function destroy(User $user): \Symfony\Component\HttpFoundation\Response
    {
        abort_unless(request()->user()->role === 'admin', 403, 'إدارة الحسابات متاحة لمدير النظام فقط.');
        abort_if($user->id === request()->user()->id || $user->role === 'admin', 403, 'لا يمكن حذف حساب المدير الحالي أو حساب Admin.');
        $user->delete();
        if (request()->expectsJson()) {
            return response()->json(['deleted' => true, 'message' => 'تم الحذف بنجاح']);
        }
        return redirect()->route('permissions.index')->with('status', 'تم حذف حساب الدخول.');
    }

    public function updateRoleDefaults(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403);
        $data = $request->validate([
            'role' => ['required', Rule::in(array_values(self::ROLE_MAP))],
            'permissions' => ['array'], 'permissions.*' => ['string', Rule::in(self::MODULES)],
        ]);
        foreach (self::MODULES as $module) {
            RolePermission::updateOrCreate(['role' => $data['role'], 'module' => $module], ['allowed' => in_array($module, $data['permissions'] ?? [], true)]);
        }
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => 'تم تحديث الصلاحيات الافتراضية للدور.']);
        }

        return back()->with('status', 'تم تحديث الصلاحيات الافتراضية للدور.');
    }

    private function roleCode(string $label): string
    {
        return $label === 'مدير النظام' ? 'admin' : (self::ROLE_MAP[$label] ?? 'lawyer');
    }

    private function validated(Request $request, bool $creating, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100', 'regex:/^[\p{L}][\p{L}\s.\'-]*$/u'],
            'username' => ['required', 'alpha_dash', 'min:3', 'max:50', Rule::unique('users', 'username')->ignore($user?->id)],
            'email' => ['required', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => [$creating ? 'required' : 'nullable', 'string', 'min:8', 'max:100', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{6,30}$/'],
            'country' => ['required', \Illuminate\Validation\Rule::in(['مصر', 'السعودية', 'الإمارات'])],
            'role' => ['required', Rule::in(array_merge(array_keys(self::ROLE_MAP), ['مدير النظام']))],
            'status' => ['required', Rule::in(['نشط', 'غير نشط'])],
            'permissions' => ['nullable', 'array'], 'permissions.*' => ['string', Rule::in(self::MODULES)],
        ]);
    }

    private function saveOverrides(User $user, array $permissions): void
    {
        UserPermission::where('user_id', $user->id)->delete();
        foreach (self::MODULES as $module) {
            $roleDefault = (bool) (RolePermission::where('role', $user->role)->where('module', $module)->value('allowed') ?? false);
            $userChoice = in_array($module, $permissions, true);
            if ($userChoice !== $roleDefault) {
                UserPermission::create(['user_id' => $user->id, 'module' => $module, 'allowed' => $userChoice]);
            }
        }
    }
}
