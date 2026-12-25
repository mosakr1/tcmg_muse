<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Concerns\ManagesRecords;
use Illuminate\View\View;
use App\Services\DatabaseChartData;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ClientController extends Controller
{
    use ManagesRecords;
    protected string $module = 'clients';
    public function index(Request $request, DatabaseChartData $charts): View
    {
        $clients = $this->records('clients');
        foreach (\App\Models\User::where('role', 'client')->orderByDesc('created_at')->get() as $registeredClient) {
            $clients[] = [
                'id' => 'user-' . $registeredClient->id,
                'name' => $registeredClient->name,
                'country' => $registeredClient->country ?? 'مصر',
                'phone' => $registeredClient->phone ?? '',
                'email' => $registeredClient->email,
                'client_type' => 'أفراد',
                'created_at' => $registeredClient->created_at?->format('Y-m-d H:i:s'),
            ];
        }
        $chartData = $charts->clientCharts();
        $countries = ['مصر', 'السعودية', 'الإمارات'];
        $clientTypes = ['أفراد', 'شركات'];

        return view('clients.index', [
            'clients' => $clients,
            'clientsTotal' => count($clients),
            'clientsCurrentPage' => 1,
            'clientsLastPage' => 1,
            'clientsBarChart' => $chartData['monthly'],
            'nationalitiesChart' => $chartData['nationalities'],
            'countries' => $countries,
            'clientTypes' => $clientTypes,
        ]);
    }

    public function update(Request $request, int $record): RedirectResponse|JsonResponse
    {
        $item = \App\Models\Record::where('module', 'clients')->findOrFail($record);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'in:مصر,السعودية,الإمارات'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'client_type' => ['required', 'in:أفراد,شركات'],
        ]);

        $item->update(['data' => $validated]);

        return $this->saved($request, $item, 'تم تحديث بيانات العميل بنجاح.');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'in:مصر,السعودية,الإمارات'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'client_type' => ['required', 'in:أفراد,شركات'],
        ]);

        return $this->saveRecord($request, 'clients', $validated);
    }

    public function history(int $user): View
    {
        $client = \App\Models\User::where('role', 'client')->findOrFail($user);
        $match = function ($q, string $table) use ($client) {
            $q->where(function ($w) use ($client, $table) {
                if (Schema::hasColumn($table, 'user_id')) $w->orWhere('user_id', $client->id);
                if ($client->email) $w->orWhere('email', $client->email);
                if (!empty($client->phone)) $w->orWhere('phone', $client->phone);
            });
            return $q;
        };
        $bookings = Schema::hasTable('bookings') ? $match(DB::table('bookings'), 'bookings')->orderByDesc('created_at')->get() : collect();
        $requests = Schema::hasTable('public_consultations') ? $match(DB::table('public_consultations'), 'public_consultations')->orderByDesc('created_at')->get() : collect();
        $business = Schema::hasTable('business_registrations') ? $match(DB::table('business_registrations'), 'business_registrations')->orderByDesc('created_at')->get() : collect();
        return view('clients.history', compact('client', 'bookings', 'requests', 'business'));
    }
}
