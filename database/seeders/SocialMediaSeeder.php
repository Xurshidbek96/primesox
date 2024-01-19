<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SocialMediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('social_medias')->insert([
            'youtube' => 'not available',
            'telegram' => 'not available',
            'vk' => 'not available',
            'twitter' => 'not available',
            'tiktok' => 'not available',
            'facebook' => 'not available',
            'yandex_dzen' => 'not available',
        ]) ;
    }
}
