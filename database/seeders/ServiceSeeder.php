<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::create([
            'title' => 'Danışmanlık',
            'slug' => 'danismanlik',
            'icon' => 'defaults/icon-handshake.png',
            'sort_order' => 1,
            'summary' => 'Kamu yönetimi ve yerel yönetimlerde strateji, organizasyon, süreç ve yönetişim alanlarında çözüm ve uygulama desteği sunarız.',
            'content' => <<<'MD'
                ## Kapsam
                Kurumların stratejik hedeflerine ulaşabilmesi için yönetim sistemlerini bütüncül bir bakışla ele alıyoruz. Mevcut durumu analiz ediyor, ihtiyaca özel çözümler tasarlıyor ve uygulama sürecinde kurumunuzun yanında yer alıyoruz.

                ## Çalışma Alanlarımız
                - Stratejik plan hazırlama ve güncelleme
                - Organizasyon yapısı ve görev tanımları
                - İş süreçleri analizi ve iyileştirme
                - İç kontrol ve risk yönetimi sistemleri
                - Performans yönetimi ve göstergeler

                ## Ne Kazandırır?
                Şeffaf, hesap verebilir ve etkin işleyen bir yönetim yapısı; ölçülebilir hedefler ve sürdürülebilir sonuçlar.
                MD,
        ]);

        Service::create([
            'title' => 'Araştırma',
            'slug' => 'arastirma',
            'icon' => 'defaults/icon-search.png',
            'sort_order' => 2,
            'summary' => 'Kamu politikaları, yerel yönetim uygulamaları ve güncel yönetişim konularında nitelikli analiz ve değerlendirmeler hazırlarız.',
            'content' => <<<'MD'
                ## Kapsam
                Karar alma süreçlerini güçlendirecek bilimsel ve uygulamaya dönük araştırmalar yürütüyoruz. Nicel ve nitel yöntemleri bir arada kullanarak kurumunuza yol gösterecek bulgular üretiyoruz.

                ## Çalışma Alanlarımız
                - Vatandaş memnuniyeti ve ihtiyaç analizi araştırmaları
                - Politika analizi ve etki değerlendirmesi
                - Kurumsal kapasite ve mevcut durum analizleri
                - Karşılaştırmalı iyi uygulama incelemeleri

                ## Ne Kazandırır?
                Veriye dayalı kararlar, önceliklerin doğru belirlenmesi ve kaynakların etkin kullanımı.
                MD,
        ]);

        Service::create([
            'title' => 'Eğitim ve Meslekî Gelişim',
            'slug' => 'egitim-ve-mesleki-gelisim',
            'icon' => 'defaults/icon-book.png',
            'sort_order' => 3,
            'summary' => 'Kamu yönetimi ve belediyecilik alanlarında uygulama odaklı eğitimler ve meslekî gelişim programlarıyla kurumsal kapasiteyi destekleriz.',
            'content' => <<<'MD'
                ## Kapsam
                Kurum çalışanlarının bilgi ve becerilerini geliştiren, doğrudan iş süreçlerine yansıyan eğitim programları tasarlıyoruz.

                ## Programlarımız
                - Stratejik yönetim ve planlama eğitimleri
                - Mevzuat ve uygulama eğitimleri
                - Yönetici geliştirme programları
                - Proje döngüsü yönetimi
                - Kurum içi eğitici eğitimi

                ## Ne Kazandırır?
                Güçlenen kurumsal kapasite, ortak bir yönetim dili ve kalıcı öğrenme kültürü.
                MD,
        ]);
    }
}
