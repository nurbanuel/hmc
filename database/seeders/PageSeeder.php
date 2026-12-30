<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        Page::create([
            'title' => 'Kurumsal',
            'slug' => 'kurumsal',
            'subtitle' => 'Strateji, araştırma ve yönetişim alanında güvenilir çözüm ortağınız',
            'content' => <<<'MD'
                ## Hakkımızda
                HMC Strateji Araştırma Yönetişim, kamu kurumları ve yerel yönetimlerin hedeflerine ulaşmasını destekleyen bir danışmanlık firmasıdır. Kurumların ihtiyaçlarını doğru tespit ederek uygulanabilir, ölçülebilir ve sürdürülebilir çözümler geliştiriyoruz.

                Alanında deneyimli uzman kadromuzla stratejik yönetim, kurumsal yapılanma, iç kontrol, araştırma ve eğitim alanlarında hizmet veriyoruz.

                ## Misyonumuz
                Kamu yönetiminde etkinlik, şeffaflık ve hesap verebilirliği güçlendiren çözümlerle kurumların kapasitesini artırmak.

                ## Vizyonumuz
                Yönetişim alanında bilgi üreten, uygulamaya yön veren ve güvenilir bir referans noktası olmak.

                ## Değerlerimiz
                - **Bağımsızlık:** Değerlendirmelerimizi nesnel verilere dayandırırız.
                - **Şeffaflık:** Süreçleri açık ve izlenebilir biçimde yürütürüz.
                - **Sürdürülebilirlik:** Kalıcı ve kuruma mal olan çözümler üretiriz.
                - **İş birliği:** Kurumlarla birlikte düşünür, birlikte uygularız.
                MD,
        ]);

        Page::create([
            'title' => 'Gizlilik Politikası',
            'slug' => 'gizlilik',
            'subtitle' => 'Kişisel verilerinizin güvenliği bizim için önemlidir',
            'content' => <<<'MD'
                ## Genel
                Bu gizlilik politikası, web sitemizi ziyaret eden ve hizmetlerimizden yararlanan kişilerin bilgilerinin nasıl toplandığını, kullanıldığını ve korunduğunu açıklar.

                ## Toplanan Bilgiler
                Form aracılığıyla paylaştığınız ad soyad, kurum, iletişim bilgileri ve mesaj içerikleri yalnızca talebinizi yanıtlamak amacıyla kullanılır.

                ## Çerezler
                Sitemiz yalnızca oturum yönetimi için zorunlu çerezler kullanır.

                ## İletişim
                Gizlilik politikamızla ilgili sorularınız için iletişim sayfamızdan bize ulaşabilirsiniz.
                MD,
        ]);

        Page::create([
            'title' => 'KVKK Aydınlatma Metni',
            'slug' => 'kvkk',
            'subtitle' => '6698 sayılı Kişisel Verilerin Korunması Kanunu kapsamında aydınlatma metni',
            'content' => <<<'MD'
                ## Veri Sorumlusu
                HMC Strateji Araştırma Yönetişim Ltd. Şti. olarak kişisel verilerinizi 6698 sayılı Kanun kapsamında veri sorumlusu sıfatıyla işlemekteyiz.

                ## İşlenen Kişisel Veriler
                - Kimlik bilgileri (ad soyad)
                - İletişim bilgileri (e-posta, telefon)
                - Mesleki bilgiler (kurum, unvan)

                ## İşleme Amaçları
                Kişisel verileriniz; taleplerinizin değerlendirilmesi, hizmet sunumu, üyelik işlemleri ve yasal yükümlülüklerin yerine getirilmesi amaçlarıyla işlenir.

                ## Haklarınız
                Kanunun 11. maddesi kapsamındaki haklarınıza ilişkin taleplerinizi iletişim kanallarımız aracılığıyla bize iletebilirsiniz.
                MD,
        ]);
    }
}
