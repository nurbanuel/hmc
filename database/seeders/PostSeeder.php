<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        Post::create([
            'title' => 'Kurumsal Yapı ve İşleyiş Neden Önemli?',
            'slug' => 'kurumsal-yapi-ve-isleyis-neden-onemli',
            'category' => 'Yönetişim',
            'image' => 'defaults/post-kurumsal.png',
            'published_at' => '2026-12-10 10:00:00',
            'is_featured' => true,
            'excerpt' => 'Kamu kurumlarında etkin, şeffaf ve hesap verebilir bir yönetim için kurumsal yapının ve işleyişin doğru kurgulanması temel bir gerekliliktir.',
            'content' => <<<'MD'
                Kamu kurumlarında etkin, şeffaf ve hesap verebilir bir yönetim için kurumsal yapının ve işleyişin doğru kurgulanması temel bir gerekliliktir.

                ## Yapı ile Strateji Arasındaki Bağ
                Kurumların stratejik hedeflerine ulaşabilmesi, bu hedefleri taşıyacak bir organizasyon yapısına sahip olmalarına bağlıdır. Görev, yetki ve sorumlulukların net tanımlanmadığı yapılarda iş tekrarları, gecikmeler ve hesap verebilirlik sorunları kaçınılmaz hâle gelir.

                ## Dikkat Edilmesi Gerekenler
                - Birimler arası görev dağılımının açık ve yazılı olması
                - Süreç sahipliğinin tanımlanması
                - Karar alma süreçlerinin şeffaf biçimde belgelenmesi
                - Performansın ölçülebilir göstergelerle izlenmesi

                ## Sonuç
                Doğru kurgulanmış bir kurumsal yapı, yalnızca bugünün işlerini kolaylaştırmakla kalmaz; kurumun değişen koşullara uyum sağlama kapasitesini de güçlendirir.
                MD,
        ]);

        Post::create([
            'title' => 'Risk Odaklı Yönetim ve İç Kontrol',
            'slug' => 'risk-odakli-yonetim-ve-ic-kontrol',
            'category' => 'İç Kontrol',
            'image' => 'defaults/post-risk.png',
            'published_at' => '2026-12-03 10:00:00',
            'is_featured' => true,
            'excerpt' => 'Kamu yönetiminde hedeflere ulaşmanın, kaynakların etkin kullanımının ve sürdürülebilirliğin önemli araçlarından biri risk odaklı yönetim ve iç kontroldür.',
            'content' => <<<'MD'
                Kamu yönetiminde hedeflere ulaşmanın, kaynakların etkin kullanımının ve sürdürülebilirliğin önemli araçlarından biri risk odaklı yönetim ve iç kontroldür.

                ## Risk Odaklı Yaklaşım
                Risk odaklı yönetim, kurumun hedeflerine ulaşmasını engelleyebilecek olayları önceden belirlemeyi, bu olayların olasılık ve etkilerini değerlendirmeyi ve uygun kontrol faaliyetlerini tasarlamayı amaçlar.

                ## İç Kontrolün Bileşenleri
                - Kontrol ortamı
                - Risk değerlendirmesi
                - Kontrol faaliyetleri
                - Bilgi ve iletişim
                - İzleme

                ## Uygulamada Başarı
                İç kontrol sisteminin başarısı, belgelerden çok kurum kültürüne yerleşmesine bağlıdır. Bu nedenle yönetimin sahiplenmesi ve çalışanların sürece katılımı kritik önemdedir.
                MD,
        ]);

        Post::create([
            'title' => 'Yerel Yönetimlerde Stratejik Planlama',
            'slug' => 'yerel-yonetimlerde-stratejik-planlama',
            'category' => 'Stratejik Yönetim',
            'image' => 'defaults/hero.jpg',
            'published_at' => '2026-11-20 10:00:00',
            'excerpt' => 'Stratejik planlar, belediyelerin kaynaklarını önceliklere göre yönlendirmesini ve hizmet kalitesini ölçülebilir biçimde artırmasını sağlar.',
            'content' => <<<'MD'
                Stratejik planlar, belediyelerin kaynaklarını önceliklere göre yönlendirmesini ve hizmet kalitesini ölçülebilir biçimde artırmasını sağlar.

                ## Katılımcılık
                Başarılı bir stratejik plan; çalışanların, paydaşların ve vatandaşların görüşlerini sürece dahil eder.

                ## Ölçülebilir Hedefler
                Hedeflerin performans göstergeleriyle desteklenmesi, planın uygulanabilirliğini ve izlenebilirliğini artırır.
                MD,
        ]);
    }
}
