<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_title' => 'HMC Danışmanlık | Strateji Araştırma Yönetişim',
            'meta_description' => 'Strateji, araştırma ve yönetişim temelli profesyonel danışmanlık. Kamu yönetimi ve yerel yönetimler için çözüm ortağınız.',
            'favicon' => 'defaults/logo.png',
            'contact_address' => 'Kızılay Mah. Atatürk Bulvarı No: 00 Kat: 0, Çankaya / Ankara',
            'contact_phone' => '+90 312 000 00 00',
            'contact_email' => 'info@hmcdanismanlik.com',
            'working_hours' => 'Pazartesi – Cuma, 09:00 – 18:00',
            'map_url' => '',
            'linkedin_url' => '',
            'instagram_url' => '',
            'x_url' => '',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
