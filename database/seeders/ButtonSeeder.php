<?php

namespace Database\Seeders;

use App\Models\Button;
use Illuminate\Database\Seeder;

class ButtonSeeder extends Seeder
{
    public function run(): void
    {
        $buttons = [
            // slug, admin name, location, label, url
            ['topbar_login', 'Üye Girişi', 'Üst Bilgi Çubuğu (masaüstü)', 'Üye Girişi', '/uye-girisi'],
            ['header_login', 'Üye Girişi', 'Header (mobil)', 'Üye Girişi', '/uye-girisi'],
            ['hero_primary', 'Talep Oluştur', 'Ana Sayfa – Hero', 'Talep Oluştur', '/talep-olustur'],
            ['hero_secondary', 'Hizmetlerimizi İnceleyin', 'Ana Sayfa – Hero', 'Hizmetlerimizi İnceleyin', '/hizmetler'],
            ['monitoring_login', 'Üye Girişi', 'Ana Sayfa – Danışmanlık İzleme Kartı', 'Üye Girişi', '/uye-girisi'],
            ['regulation_go', 'Sisteme Git', 'Ana Sayfa – Mevzuat Takip Sistemi Kartı', 'Sisteme Git', '/mevzuat-takip-sistemi'],
            ['regulation_subscribe', 'Abonelik Talebi', 'Ana Sayfa – Mevzuat Takip Sistemi Kartı', 'Abonelik Talebi', '/abonelik-talebi'],
            ['notes_all', 'Tüm Yazılar', 'Ana Sayfa – Çalışmalardan Notlar', 'Tüm Yazılar', '/notlar'],
            ['cta_primary', 'Talep Oluştur', 'Sayfa Sonu Çağrı Alanı', 'Talep Oluştur', '/talep-olustur'],
            ['cta_secondary', 'İletişime Geçin', 'Sayfa Sonu Çağrı Alanı', 'İletişime Geçin', '/iletisim'],
            ['login_register', 'Üyelik Başvurusu', 'Üye Girişi Sayfası', 'Üyelik başvurusu yapın', '/uye-ol'],
        ];

        foreach ($buttons as $order => [$slug, $name, $location, $label, $url]) {
            Button::forceCreate(compact('slug', 'name', 'location', 'label', 'url') + ['sort_order' => $order]);
        }
    }
}
