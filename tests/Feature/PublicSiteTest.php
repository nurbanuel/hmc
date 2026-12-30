<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Section;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\SubscriptionRequest;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    public static function pages(): array
    {
        return array_map(fn ($url) => [$url], [
            '/', '/kurumsal', '/sayfa/gizlilik', '/sayfa/kvkk', '/hizmetler', '/hizmetler/arastirma',
            '/nasil-calisiyoruz', '/notlar', '/notlar/risk-odakli-yonetim-ve-ic-kontrol',
            '/mevzuat-takip-sistemi', '/mevzuat-takip-sistemi?q=plan&kategori=KVKK',
            '/mevzuat-takip-sistemi/kamu-ic-kontrol-standartlarina-iliskin-guncelleme',
            '/talep-olustur', '/abonelik-talebi', '/iletisim', '/uye-girisi', '/uye-ol',
        ]);
    }

    #[DataProvider('pages')]
    public function test_page_renders(string $url): void
    {
        $this->get($url)->assertOk()->assertSee('HMC Strateji Araştırma Yönetişim Ltd. Şti.', false);
    }

    public function test_every_internal_link_on_the_home_page_resolves(): void
    {
        preg_match_all('#href="http://localhost(?::\d+)?(/[^"\#]*)?"#', $this->get('/')->getContent(), $matches);

        $pages = array_filter(array_unique($matches[1]), fn ($path) => $path && ! preg_match('#^/(build|storage)/#', $path));
        $this->assertGreaterThan(10, count($pages));

        foreach ($pages as $path) {
            $this->get($path)->assertSuccessful();
        }
    }

    public function test_unknown_pages_return_404(): void
    {
        $this->get('/olmayan-sayfa')->assertNotFound()->assertSee('Sayfa bulunamadı');
        $this->get('/hizmetler/olmayan')->assertNotFound();
    }

    public function test_hidden_section_is_not_rendered(): void
    {
        Section::where('slug', 'hero')->update(['is_active' => false]);

        $this->get('/')->assertOk()->assertDontSee('Hedefi Olanlarla Çalışıyoruz.');
    }

    public function test_regulation_detail_is_members_only(): void
    {
        $this->get('/mevzuat-takip-sistemi/kamu-ic-kontrol-standartlarina-iliskin-guncelleme')
            ->assertSee('Uzman değerlendirmesi üyelerimize özeldir.');
    }

    public function test_service_request_is_validated_and_stored(): void
    {
        $this->post('/talep-olustur', [])->assertSessionHasErrors(['full_name', 'email', 'phone', 'subject', 'message', 'kvkk']);

        $this->post('/talep-olustur', [
            'full_name' => 'Test Kişi', 'institution' => 'Test Belediyesi', 'email' => 'test@example.com',
            'phone' => '0312 000 00 00', 'service_id' => Service::first()->id, 'subject' => 'Stratejik plan',
            'message' => 'Stratejik plan hazırlığı için destek almak istiyoruz.', 'kvkk' => '1',
        ])->assertRedirect('/talep-olustur')->assertSessionHas('success');

        $this->assertNotNull(ServiceRequest::sole()->kvkk_accepted_at);
    }

    public function test_subscription_request_is_stored(): void
    {
        $this->post('/abonelik-talebi', [
            'institution' => 'Test Üniversitesi', 'institution_type' => 'university', 'contact_name' => 'Test Kişi',
            'job_title' => 'Daire Başkanı', 'email' => 'test@example.com', 'phone' => '+90 312 000 00 00',
            'user_count' => 5, 'plan' => 'yearly', 'kvkk' => '1',
        ])->assertSessionHasNoErrors()->assertSessionHas('success');

        $this->assertSame(1, SubscriptionRequest::count());
    }

    public function test_contact_message_is_stored(): void
    {
        $this->post('/iletisim', ['full_name' => 'Test', 'email' => 'yanlis', 'subject' => 'x', 'message' => 'kısa', 'kvkk' => '1'])
            ->assertSessionHasErrors(['email', 'message']);

        $this->post('/iletisim', ['full_name' => 'Test', 'email' => 'a@example.com', 'subject' => 'Bilgi', 'message' => 'Bilgi almak istiyorum.', 'kvkk' => '1'])
            ->assertSessionHasNoErrors();

        $this->assertSame(1, ContactMessage::count());
    }
}
