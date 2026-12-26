<?php

namespace App\Support;

use App\Models\Record;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class BusinessClients
{
    /**
     * Register a business-registration requester in Clients once.
     *
     * The same person/company is recognised by email or phone, including a
     * registered client account, so repeat requests do not create duplicates.
     * Returns true only when a new Clients record was created.
     */
    public static function register(object|array $registration): bool
    {
        if (!Schema::hasTable('records')) {
            return false;
        }

        $row = is_array($registration) ? (object) $registration : $registration;
        $email = mb_strtolower(trim((string) ($row->email ?? '')));
        $phone = trim((string) ($row->phone ?? ''));
        $normalizedPhone = self::normalizePhone($phone);

        $exists = Record::withoutGlobalScope('active_branch')
            ->where('module', 'clients')
            ->get()
            ->contains(function (Record $client) use ($email, $normalizedPhone) {
                $clientEmail = mb_strtolower(trim((string) ($client->data['email'] ?? '')));
                $clientPhone = self::normalizePhone((string) ($client->data['phone'] ?? ''));

                return ($email !== '' && $clientEmail === $email)
                    || ($normalizedPhone !== '' && $clientPhone === $normalizedPhone);
            });

        if (!$exists && Schema::hasTable('users')) {
            $exists = User::where('role', 'client')
                ->get(['email', 'phone'])
                ->contains(function (User $client) use ($email, $normalizedPhone) {
                    return ($email !== '' && mb_strtolower(trim((string) $client->email)) === $email)
                        || ($normalizedPhone !== '' && self::normalizePhone((string) ($client->phone ?? '')) === $normalizedPhone);
                });
        }

        if ($exists) {
            return false;
        }

        Record::create([
            'module' => 'clients',
            'data' => [
                'business_id' => $row->id ?? null,
                'name' => $row->company_name ?? $row->name ?? '',
                'country' => SiteRequests::branchFor('business', $row) ?? 'مصر',
                'phone' => $phone,
                'email' => $email,
                'client_type' => 'شركات',
            ],
        ]);

        return true;
    }

    /**
     * Remove the Clients record created from this request, if any.
     * Clients that existed independently (no matching business_id) stay.
     */
    public static function removeForBusiness(int|string $businessId): bool
    {
        if (!Schema::hasTable('records')) {
            return false;
        }

        $removed = false;
        Record::withoutGlobalScope('active_branch')
            ->where('module', 'clients')
            ->get()
            ->filter(fn (Record $client) => ($client->data['business_id'] ?? null) == $businessId)
            ->each(function (Record $client) use (&$removed) {
                $client->delete();
                $removed = true;
            });

        return $removed;
    }

    private static function normalizePhone(string $phone): string
    {
        $phone = trim($phone);
        $prefix = str_starts_with($phone, '+') ? '+' : '';
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        return $digits === '' ? '' : $prefix.$digits;
    }
}
