<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnalyticSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('analytics')->insert([
            'google_analytic' => 'not available',
            'bin_analytic' => 'not available',
            'yandex_analytic' => 'not available'
        ]) ;
    }
}
