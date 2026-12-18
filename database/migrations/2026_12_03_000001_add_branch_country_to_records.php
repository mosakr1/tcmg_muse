<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::table('users')
            ->whereNull('country')
            ->orWhereNotIn('country', ['مصر', 'السعودية', 'الإمارات'])
            ->update(['country' => 'مصر']);

        Schema::table('records', function (Blueprint $table) {
            $table->string('branch_country', 100)->nullable()->after('created_by')->index();
        });

        DB::table('records')->orderBy('id')->chunkById(500, function ($records) {
            foreach ($records as $record) {
                $userCountry = $record->created_by
                    ? DB::table('users')->where('id', $record->created_by)->value('country')
                    : null;
                $data = is_string($record->data) ? json_decode($record->data, true) : (array) $record->data;
                $legacyCountry = is_array($data) ? ($data['country'] ?? null) : null;
                $branch = in_array($userCountry, ['مصر', 'السعودية', 'الإمارات'], true)
                    ? $userCountry
                    : (in_array($legacyCountry, ['مصر', 'السعودية', 'الإمارات'], true) ? $legacyCountry : 'مصر');

                DB::table('records')->where('id', $record->id)->update(['branch_country' => $branch]);
            }
        });
    }

    public function down(): void
    {
        DB::table('users')
            ->whereNull('country')
            ->orWhereNotIn('country', ['مصر', 'السعودية', 'الإمارات'])
            ->update(['country' => 'مصر']);

        Schema::table('records', function (Blueprint $table) {
            $table->dropIndex(['branch_country']);
            $table->dropColumn('branch_country');
        });
    }
};
