<?php

namespace Database\Seeders;

use App\Models\Regulation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Sample records; titles are marked "(Örnek)" until real content is entered from the panel.
 */
class RegulationSeeder extends Seeder
{
    public function run(): void
    {
        $records = [
            ['Kamu İç Kontrol Standartlarına İlişkin Güncelleme (Örnek)', 'İç Kontrol', 'Örnek-2026/01', '2026-12-15',
                'İç kontrol standartlarının uygulanmasına yönelik yeni düzenlemeler ve kamu idarelerinin yükümlülükleri.',
                "## Uzman Değerlendirmesi\nDüzenleme, kamu idarelerinin risk değerlendirmesi süreçlerini daha sistematik hâle getirmeyi amaçlamaktadır.\n\n## Kurumlar İçin Yapılması Gerekenler\n- Risk kayıtlarının güncellenmesi\n- Süreç sahiplerinin belirlenmesi\n- İzleme raporlarının dönemsel hazırlanması"],
            ['Belediyelerde Stratejik Plan Hazırlama Esasları (Örnek)', 'Stratejik Yönetim', 'Örnek-2026/02', '2026-11-28',
                'Stratejik planların hazırlanması, izlenmesi ve değerlendirilmesine ilişkin usul ve esaslar.',
                "## Uzman Değerlendirmesi\nPlanlama sürecinde paydaş katılımı ve performans göstergelerinin ölçülebilirliği öne çıkmaktadır.\n\n## Uygulama Önerileri\n- Paydaş analizinin erken aşamada yapılması\n- Hedef ve göstergelerin bütçe ile ilişkilendirilmesi"],
            ['Kamu İhalelerinde Elektronik Süreçlere İlişkin Değişiklik (Örnek)', 'Kamu İhale', 'Örnek-2026/03', '2026-11-10',
                'İhale süreçlerinde elektronik ortamda yürütülecek işlemlere ilişkin usul değişiklikleri.',
                "## Uzman Değerlendirmesi\nDeğişiklik, ihale dokümanlarının elektronik ortamda hazırlanması ve sunulmasına ilişkin adımları netleştirmektedir."],
            ['Kişisel Verilerin Korunmasında Kamu Kurumlarının Yükümlülükleri (Örnek)', 'KVKK', 'Örnek-2026/04', '2026-10-22',
                'Kamu kurumlarının kişisel veri işleme faaliyetlerinde dikkat etmesi gereken hususlar.',
                "## Uzman Değerlendirmesi\nVeri envanterinin güncel tutulması ve aydınlatma yükümlülüğünün eksiksiz yerine getirilmesi önem taşımaktadır."],
            ['Mahalli İdarelerde Performans Programı Hazırlama (Örnek)', 'Stratejik Yönetim', 'Örnek-2026/05', '2026-10-05',
                'Performans programlarının hazırlanmasında kullanılacak format ve takvime ilişkin açıklamalar.',
                "## Uzman Değerlendirmesi\nPerformans programlarının stratejik planla uyumu ve faaliyet maliyetlerinin doğru hesaplanması kritik önemdedir."],
        ];

        foreach ($records as [$title, $category, $reference, $date, $summary, $content]) {
            Regulation::create([
                'title' => $title,
                'slug' => Str::slug(str_replace(' (Örnek)', '', $title)),
                'category' => $category,
                'reference_no' => $reference,
                'published_at' => $date,
                'summary' => $summary,
                'content' => $content,
            ]);
        }
    }
}
