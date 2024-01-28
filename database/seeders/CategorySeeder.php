<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            'name_ru' => 'Test 1',
            'name_en' => 'Test 1',
        ]) ;

        DB::table('categories')->insert([
            'name_ru' => 'Test 2',
            'name_en' => 'Test 2',
        ]) ;
    }
}
