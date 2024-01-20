<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('seo')->insert([
            'title_ru' => 'not available',
            'title_en' => 'not available',
            'keywords' => 'not available',
            'description_ru' => 'not available',
            'description_en' => 'not available'
        ]) ;
    }
}
