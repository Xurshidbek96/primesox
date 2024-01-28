<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sub_categories')->insert([
            'category_id' => 1,
            'name_ru' => 'Test 1',
            'name_en' => 'Test 1',
        ]) ;

        DB::table('sub_categories')->insert([
            'category_id' => 2,
            'name_ru' => 'Test 2',
            'name_en' => 'Test 2',
        ]) ;
    }
}
