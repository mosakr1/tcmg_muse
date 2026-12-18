<?php

namespace App\Http\Controllers;

use App\Models\Record;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GlobalSearchController extends Controller
{
    private const MODULES = [
        'contact' => ['label' => 'جهات الاتصال', 'route' => 'contacts.index'],
        'promotions' => ['label' => 'قائمة الترويج', 'route' => 'contacts.index'],
        'meetings' => ['label' => 'الاجتماعات', 'route' => 'contacts.index'],
        'clients' => ['label' => 'العملاء', 'route' => 'clients.index'],
        'cases' => ['label' => 'القضايا', 'route' => 'cases.index'],
        'courts' => ['label' => 'المحاكم', 'route' => 'courts.index'],
        'tasks' => ['label' => 'المهام', 'route' => 'tasks.index'],
        'hr' => ['label' => 'الموارد البشرية', 'route' => 'hr.index'],
        'attendance' => ['label' => 'الحضور والانصراف', 'route' => 'hr.index'],
        'leaves' => ['label' => 'طلبات الإجازات', 'route' => 'leaves.mine'],
        'consultations' => ['label' => 'الاستشارات', 'route' => 'consultations.index'],
    ];

    private const PER_MODULE_LIMIT = 100;

    public function index(Request $request): View
    {
        $term = trim((string) $request->query('q', ''));
        abort_if(mb_strlen($term) > 120, 422, 'عبارة البحث طويلة جدًا.');

        $results = [];
        $user = $request->user();

        if ($term !== '') {
            $needles = $this->needles($term);
            $allowed = $this->allowedModules($user);
            $counts = [];

            // One pass over the records; every module is filtered by the branch scope and by permission.
            foreach (Record::query()->orderByDesc('id')->cursor() as $record) {
                $module = (string) $record->module;
                if (!isset($allowed[$module])) continue;
                if (($counts[$module] ?? 0) >= self::PER_MODULE_LIMIT) continue;

                if ($module === 'leaves' && !$user->canAccessModule('leaves_management') && (int) $record->created_by !== (int) $user->id) {
                    continue;
                }

                $data = $record->data ?? [];
                if (!is_array($data)) continue;
                if (!$this->matches($this->haystack($data), $needles)) continue;

                $counts[$module] = ($counts[$module] ?? 0) + 1;
                $meta = self::MODULES[$module];
                $results[] = [
                    'module' => $meta['label'],
                    'title' => $this->bestTitle($data),
                    'details' => $this->details($data, $needles),
                    'url' => route($module === 'leaves' && $user->canAccessModule('leaves_management') ? 'leaves.index' : $meta['route'])
                        . '?focus_record=' . $record->id . '#record-' . $record->id,
                ];
            }

            if ($user->role === 'admin' && $user->canAccessModule('permissions')) {
                $activeBranch = \App\Support\BranchContext::current();
                foreach (User::query()->orderBy('name')->cursor() as $foundUser) {
                    if ($activeBranch !== \App\Support\BranchContext::ALL) {
                        $country = $foundUser->country ?: 'مصر';
                        if ($country !== $activeBranch) continue;
                    }
                    $hay = $this->haystack([
                        'name' => $foundUser->name,
                        'username' => $foundUser->username,
                        'email' => $foundUser->email,
                        'country' => $foundUser->country,
                    ]);
                    if (!$this->matches($hay, $needles)) continue;

                    $results[] = [
                        'module' => 'حسابات المستخدمين',
                        'title' => $foundUser->name,
                        'details' => trim(($foundUser->username ?? '') . ' · ' . ($foundUser->country ?? ''), ' ·'),
                        'url' => route('permissions.index') . '?focus_record=' . $foundUser->id,
                    ];
                }
            }
        }

        return view('search.results', ['term' => $term, 'results' => $results]);
    }

    /** Modules the signed-in account may see in the results. */
    private function allowedModules(User $user): array
    {
        $allowed = [];
        foreach (self::MODULES as $module => $meta) {
            $permission = match ($module) {
                'contact', 'promotions', 'meetings' => 'contact',
                'attendance', 'hr' => 'hr',
                'leaves' => $user->canAccessModule('leaves_management') ? 'leaves_management' : 'leaves_request',
                default => $module,
            };
            if ($user->canAccessModule($permission)) $allowed[$module] = $meta;
        }

        return $allowed;
    }

    /** Split the typed words and normalise each of them. */
    private function needles(string $term): array
    {
        $parts = preg_split('/\s+/u', $term) ?: [];
        $needles = [];
        foreach ($parts as $part) {
            $normalized = $this->normalize($part);
            if ($normalized !== '') $needles[] = $normalized;
        }

        return $needles ?: [$this->normalize($term)];
    }

    /** Every scalar value of the record, flattened into one searchable string. */
    private function haystack(array $data): string
    {
        $values = [];
        array_walk_recursive($data, function ($value) use (&$values) {
            if (is_scalar($value) && (string) $value !== '') $values[] = (string) $value;
        });

        return $this->normalize(implode(' ', $values));
    }

    /** Arabic/English folding so spelling variants, case and Arabic digits still match. */
    private function normalize(string $value): string
    {
        $value = preg_replace('/[\x{064B}-\x{065F}\x{0670}\x{06D6}-\x{06ED}]/u', '', $value) ?? $value;
        $value = str_replace(['أ', 'إ', 'آ', 'ٱ', 'ٲ', 'ٳ'], 'ا', $value);
        $value = str_replace(['ة'], 'ه', $value);
        $value = str_replace(['ى'], 'ي', $value);
        $value = str_replace(['ؤ'], 'و', $value);
        $value = str_replace(['ئ'], 'ي', $value);
        $value = str_replace(['ـ'], '', $value);
        $value = str_replace(['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'], ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'], $value);
        $value = str_replace(['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'], ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'], $value);
        $value = preg_replace('/\s+/u', ' ', $value) ?? $value;

        return mb_strtolower(trim($value), 'UTF-8');
    }

    private function matches(string $haystack, array $needles): bool
    {
        $compact = str_replace(' ', '', $haystack);

        foreach ($needles as $needle) {
            if ($needle === '') continue;
            if (str_contains($haystack, $needle)) continue;
            // "عبدالله" must still find "عبد الله".
            if (str_contains($compact, str_replace(' ', '', $needle))) continue;

            return false;
        }

        return true;
    }

    private function bestTitle(array $data): string
    {
        foreach (['name', 'title', 'case_number', 'number', 'employee', 'consultation', 'court_name', 'client', 'user'] as $key) {
            if (!empty($data[$key]) && is_scalar($data[$key])) return (string) $data[$key];
        }

        return 'سجل';
    }

    private function details(array $data, array $needles): string
    {
        $parts = [];
        foreach ($data as $value) {
            if (!is_scalar($value) || (string) $value === '') continue;
            $normalized = $this->normalize((string) $value);
            foreach ($needles as $needle) {
                if ($needle !== '' && str_contains($normalized, $needle)) {
                    $parts[] = (string) $value;
                    break;
                }
            }
            if (count($parts) >= 3) break;
        }

        return implode(' · ', array_unique($parts));
    }
}
