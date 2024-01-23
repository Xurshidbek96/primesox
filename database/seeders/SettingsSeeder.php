<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('business_informations')->insert([
            'name_ru' => 'Test',
            'name_en' => 'Test',
            'email' => 'test@mail.ru',
            'whatsapp' => 'Test',
            'telegram' => 'Test',
            'address_ru' => 'Test',
            'address_en' => 'Test',
            'company_en' => 'Test',
            'company_ru' => 'Test',
            'contact_ru' => 'Test',
            'contact_en' => 'Test',
        ]) ;

        DB::table('social_medias')->insert([
            'youtube' => 'not available',
            'telegram' => 'not available',
            'vk' => 'not available',
            'twitter' => 'not available',
            'tiktok' => 'not available',
            'facebook' => 'not available',
            'yandex_dzen' => 'not available',
        ]) ;

        DB::table('analytics')->insert([
            'google_analytic' => 'not available',
            'bin_analytic' => 'not available',
            'yandex_analytic' => 'not available'
        ]) ;

        DB::table('documents')->insert([
            'terms_ru' => 'not available',
            'terms_en' => 'not available',
            'privacy_policy_ru' => 'not available',
            'privacy_policy_en' => 'not available',
            'cookie_policy_ru' => 'not available',
            'cookie_policy_en' => 'not available',
            'cancellation_policy_ru' => 'not available',
            'cancellation_policy_en' => 'not available',
            'service_level_ru' => 'not available',
            'service_level_en' => 'not available',
        ]) ;

        DB::table('seo')->insert([
            'title_ru' => 'not available',
            'title_en' => 'not available',
            'keywords' => 'not available',
            'description_ru' => 'not available',
            'description_en' => 'not available'
        ]) ;
    }
}
