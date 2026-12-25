<?php

namespace Database\Seeders;

use App\Models\Lawyer;
use App\Support\LawyersData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class LawyersSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('lawyers')) {
            return;
        }
        foreach (LawyersData::seedRows() as $row) {
            Lawyer::updateOrCreate(['name_ar' => $row['name_ar']], $row);
        }
    }
}
