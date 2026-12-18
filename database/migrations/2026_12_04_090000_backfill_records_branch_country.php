<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Point every existing record at the branch of its own country field, so the
     * per-country filter matches the data instead of the account that created it.
     */
    public function up(): void
    {
        $countries = ['مصر', 'السعودية', 'الإمارات'];

        DB::table('records')->orderBy('id')->chunkById(500, function ($rows) use ($countries) {
            foreach ($rows as $row) {
                $data = json_decode((string) ($row->data ?? ''), true);
                $country = is_array($data) ? ($data['country'] ?? null) : null;

                if (is_string($country) && in_array($country, $countries, true) && $row->branch_country !== $country) {
                    DB::table('records')->where('id', $row->id)->update(['branch_country' => $country]);
                }
            }
        });
    }

    public function down(): void
    {
        // Data correction only; nothing to undo.
    }
};
