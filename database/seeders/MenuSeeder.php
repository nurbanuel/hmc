<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            'header' => [
                'Kurumsal' => '/kurumsal',
                'Hizmetler' => '/hizmetler',
                'Nasıl Çalışıyoruz?' => '/nasil-calisiyoruz',
                'Çalışmalardan Notlar' => '/notlar',
                'Mevzuat Takip Sistemi' => '/mevzuat-takip-sistemi',
                'İletişim' => '/iletisim',
            ],
            'footer' => [
                'İletişim' => '/iletisim',
                'Gizlilik' => '/sayfa/gizlilik',
                'KVKK' => '/sayfa/kvkk',
            ],
        ];

        foreach ($menus as $location => $items) {
            $order = 0;
            foreach ($items as $label => $url) {
                MenuItem::create(['label' => $label, 'url' => $url, 'location' => $location, 'sort_order' => ++$order]);
            }
        }
    }
}
