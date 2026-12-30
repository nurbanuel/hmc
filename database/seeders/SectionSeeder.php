<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            // slug, admin name, group, title, subtitle, body, image, icon
            ['topbar', 'Üst Bilgi Çubuğu', 'Genel', 'HMC Danışmanlık', 'Strateji Araştırma Yönetişim', null, null, null],
            ['header', 'Header (Logo ve Menü)', 'Genel', 'HMC Danışmanlık', 'Menü', null, 'defaults/logo.png', null],
            ['footer', 'Footer', 'Genel', 'HMC Strateji Araştırma Yönetişim Ltd. Şti.', '', null, null, null],
            ['cta', 'Sayfa Sonu Çağrı Alanı', 'Genel', 'Kurumunuz için doğru yol haritasını birlikte belirleyelim.', '', 'İhtiyaçlarınızı dinleyelim, hedeflerinize uygun bir çalışma planını birlikte oluşturalım.', null, null],

            ['hero', 'Ana Sayfa – Giriş (Hero)', 'Ana Sayfa', 'Hedefi Olanlarla Çalışıyoruz.', 'Strateji, Araştırma ve Yönetişim Temelli Profesyonel Danışmanlık', 'Kurumunuzun ihtiyaçlarını belirliyor; hedeflerinize uygun yönetim sistemleri, süreçler ve gelişim programları tasarlıyor; uygulamayı destekliyor ve sonuçları birlikte değerlendiriyoruz.', 'defaults/hero.jpg', null],
            ['monitoring', 'Ana Sayfa – Danışmanlık İzleme Kartı', 'Ana Sayfa', 'Danışmanlık İzleme', '', 'İşlerinizi, belgelerinizi ve süreçlerinizi takip edin.', null, 'defaults/icon-laptop.png'],
            ['regulation', 'Ana Sayfa – Mevzuat Takip Sistemi Kartı', 'Ana Sayfa', 'Mevzuat Takip Sistemi', '', 'Güncel mevzuat, uzman değerlendirmeleri ve uygulama desteği.', null, 'defaults/icon-documents.png'],
            ['services', 'Ana Sayfa – Hizmetlerimiz Başlığı', 'Ana Sayfa', 'Hizmetlerimiz', '', null, null, null],
            ['process', 'Ana Sayfa – Nasıl Çalışıyoruz? Başlığı', 'Ana Sayfa', 'Nasıl Çalışıyoruz?', '', null, null, null],
            ['notes', 'Ana Sayfa – Çalışmalardan Notlar Başlığı', 'Ana Sayfa', 'Çalışmalardan Notlar', '', null, null, null],

            ['page_services', 'Hizmetler Sayfası', 'İç Sayfalar', 'Hizmetlerimiz', 'Kamu yönetimi ve yerel yönetimler için uçtan uca danışmanlık', 'Stratejiden uygulamaya, araştırmadan eğitime kadar kurumunuzun ihtiyaç duyduğu her aşamada yanınızdayız.', null, null],
            ['page_process', 'Nasıl Çalışıyoruz? Sayfası', 'İç Sayfalar', 'Nasıl Çalışıyoruz?', 'Ölçülebilir sonuçlar için dört adımlı yaklaşım', 'Her projeye kurumunuzu tanıyarak başlıyor, birlikte belirlediğimiz hedeflere ulaşana kadar süreci şeffaf biçimde yönetiyoruz.', null, null],
            ['page_notes', 'Çalışmalardan Notlar Sayfası', 'İç Sayfalar', 'Çalışmalardan Notlar', 'Saha deneyimlerimizden analizler ve değerlendirmeler', 'Kamu yönetimi, yerel yönetimler ve yönetişim alanındaki çalışmalarımızdan derlediğimiz notlar.', null, null],
            ['page_regulation', 'Mevzuat Takip Sistemi Sayfası', 'İç Sayfalar', 'Mevzuat Takip Sistemi', 'Güncel mevzuat, uzman değerlendirmeleri ve uygulama desteği', 'Kurumunuzu ilgilendiren mevzuat değişikliklerini tek ekrandan takip edin; uzman değerlendirmeleriyle uygulamaya hazırlıklı olun.', null, null],
            ['page_contact', 'İletişim Sayfası', 'İç Sayfalar', 'İletişim', 'Size nasıl yardımcı olabiliriz?', 'Sorularınız, iş birliği önerileriniz ve talepleriniz için bize ulaşın. En kısa sürede dönüş yapalım.', null, null],
            ['page_request', 'Talep Oluştur Sayfası', 'İç Sayfalar', 'Talep Oluştur', 'Kurumunuzun ihtiyacını bize iletin', 'Formu doldurmanızın ardından uzman ekibimiz ihtiyacınızı değerlendirerek sizinle iletişime geçecektir.', null, null],
            ['page_subscription', 'Abonelik Talebi Sayfası', 'İç Sayfalar', 'Abonelik Talebi', 'Mevzuat Takip Sistemi’ne kurumunuzla katılın', 'Kurumunuza uygun abonelik paketini belirleyebilmemiz için aşağıdaki bilgileri paylaşın.', null, null],
            ['page_login', 'Üye Girişi Sayfası', 'İç Sayfalar', 'Üye Girişi', 'Danışmanlık İzleme', 'İşlerinizi, belgelerinizi ve süreçlerinizi takip etmek için hesabınıza giriş yapın.', null, null],
            ['page_register', 'Üyelik Başvurusu Sayfası', 'İç Sayfalar', 'Üyelik Başvurusu', 'Danışmanlık İzleme ve Mevzuat Takip Sistemi', 'Başvurunuz ekibimiz tarafından onaylandıktan sonra hesabınızla giriş yapabilirsiniz.', null, null],
            ['member_panel', 'Üye Paneli', 'İç Sayfalar', 'Danışmanlık İzleme', 'Projelerinizin güncel durumu', 'Kurumunuz için yürütülen çalışmaların ilerlemesini ve son gelişmeleri buradan takip edebilirsiniz.', null, null],
        ];

        foreach ($sections as $order => [$slug, $name, $group, $title, $subtitle, $body, $image, $icon]) {
            Section::forceCreate(compact('slug', 'name', 'group', 'title', 'subtitle', 'body', 'image', 'icon') + ['sort_order' => $order]);
        }
    }
}
