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
    }
}
