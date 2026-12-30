<?php

namespace Database\Seeders;

use App\Models\ProcessStep;
use Illuminate\Database\Seeder;

class ProcessStepSeeder extends Seeder
{
    public function run(): void
    {
        $steps = [
            ['Analiz', 'İhtiyaçları ve mevcut durumu kapsamlı biçimde analiz ederiz.', 'Görüşmeler, doküman incelemeleri ve veri analizleriyle kurumunuzun güçlü yönlerini ve gelişim alanlarını ortaya koyarız.', 'icon-analysis.png'],
            ['Çözüm', 'Bulgulara dayalı, uygulanabilir ve sürdürülebilir çözümler geliştiririz.', 'Analiz sonuçlarını kurumunuzun önceliklerine göre değerlendirir; gerçekçi, ölçülebilir ve uygulanabilir bir yol haritası hazırlarız.', 'icon-solution.png'],
            ['Uygulama', 'Belirlenen çözümleri birlikte hayata geçiririz.', 'Çözümlerin uygulanmasında ekiplerinizle birlikte çalışır, eğitim ve rehberlikle değişimi kalıcı hâle getiririz.', 'icon-gear.png'],
            ['İzleme', 'Uygulamanın sonuçlarını takip eder, gerekli iyileştirmeleri yaparız.', 'Belirlenen göstergeler üzerinden ilerlemeyi düzenli olarak izler, raporlar ve gerektiğinde iyileştirme önerileri sunarız.', 'icon-target.png'],
        ];

        foreach ($steps as $order => [$title, $description, $detail, $icon]) {
            ProcessStep::create(compact('title', 'description', 'detail') + ['icon' => "defaults/{$icon}", 'sort_order' => $order + 1]);
        }
    }
}
