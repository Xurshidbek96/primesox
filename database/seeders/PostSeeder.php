<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('posts')->insert([
            'sub_category_id' => 1,
            'title_ru' => 'Test 1',
            'title_en' => 'Test 1',
        ]) ;

        DB::table('sub_categories')->insert([
            'category_id' => 2,
            'title_ru' => 'Test 2',
            'title_en' => 'Test 2',
        ]) ;
    }
}
