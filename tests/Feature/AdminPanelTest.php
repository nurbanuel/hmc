<?php

namespace Tests\Feature;

use App\Admin\ResourceRegistry;
use App\Models\Admin;
use App\Models\Button;
use App\Models\ContactMessage;
use App\Models\Member;
use App\Models\Section;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    private function admin(): static
    {
        return $this->actingAs(Admin::sole(), 'admin');
    }

    public function test_login_is_required_and_works(): void
    {
        $this->get('/admin')->assertRedirect('/admin/giris');
        $this->post('/admin/giris', ['email' => config('hmc.admin.email'), 'password' => 'yanlis'])->assertSessionHasErrors('email');
        $this->post('/admin/giris', ['email' => config('hmc.admin.email'), 'password' => config('hmc.admin.password')])->assertRedirect('/admin');
        $this->assertAuthenticated('admin');
    }

    public function test_member_session_does_not_grant_admin_access(): void
    {
        $this->actingAs(Member::first(), 'member')->get('/admin')->assertRedirect('/admin/giris');
    }

    public function test_every_module_list_and_form_opens(): void
    {
        $this->admin()->get('/admin')->assertOk();
        $this->get('/admin/ayarlar')->assertOk();
        $this->get('/admin/hesabim')->assertOk();

        foreach (app(ResourceRegistry::class)->all() as $key => $resource) {
            $this->get("/admin/{$key}")->assertOk();
            $this->get("/admin/{$key}/yeni")->assertStatus($resource->canCreate() ? 200 : 403);
            if ($record = $resource->query()->first()) {
                $this->get("/admin/{$key}/{$record->getKey()}")->assertOk();
            }
        }
    }

    public function test_every_section_can_be_saved_unchanged(): void
    {
        $this->admin();
        $registry = app(ResourceRegistry::class);

        foreach (Section::all() as $section) {
            $data = collect($registry->get('bolumler')->fields($section))
                ->reject(fn ($field) => $field->type === 'image')
                ->mapWithKeys(fn ($field) => [$field->name => $section->getAttribute($field->name)])->all();

            $this->put("/admin/bolumler/{$section->id}", $data)->assertSessionHasNoErrors();
        }
    }

    public function test_button_text_and_link_are_editable_and_unsafe_links_rejected(): void
    {
        $button = Button::where('slug', 'hero_primary')->sole();
        $this->admin();

        $this->put("/admin/butonlar/{$button->id}", ['label' => 'Hemen Başla', 'url' => 'javascript:alert(1)', 'is_active' => 1])
            ->assertSessionHasErrors('url');
        $this->put("/admin/butonlar/{$button->id}", ['label' => 'Hemen Başla', 'url' => '/iletisim', 'is_active' => 1, 'new_tab' => 0])
            ->assertSessionHasNoErrors();

        $this->get('/')->assertSee('Hemen Başla');
    }

    public function test_svg_uploads_are_rejected(): void
    {
        $section = Section::where('slug', 'hero')->sole();
        $path = tempnam(sys_get_temp_dir(), 'svg');
        file_put_contents($path, '<?xml version="1.0"?><svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"></svg>');

        // Real (non-fake) uploads so the MIME type is detected from the content, not the file name.
        foreach (['logo.svg', 'gizli-svg.png'] as $name) {
            $this->admin()->put("/admin/bolumler/{$section->id}", ['title' => 'Başlık', 'image' => new UploadedFile($path, $name, null, null, true)])
                ->assertSessionHasErrors('image');
        }
        unlink($path);
    }

    public function test_service_lifecycle_with_image_upload_and_cleanup(): void
    {
        $this->admin()->post('/admin/hizmetler', [
            'title' => 'Proje Yönetimi', 'sort_order' => 4, 'summary' => 'Kısa açıklama', 'is_active' => 1,
            'icon' => UploadedFile::fake()->image('ikon.png', 120, 120),
        ])->assertSessionHasNoErrors();

        $service = Service::where('slug', 'proje-yonetimi')->sole();
        Storage::disk('public')->assertExists($service->icon);
        $this->get('/hizmetler/proje-yonetimi')->assertOk();

        $old = $service->icon;
        $this->put("/admin/hizmetler/{$service->id}", [
            'title' => 'Proje Yönetimi', 'slug' => 'proje-yonetimi', 'sort_order' => 4, 'summary' => 'Kısa', 'is_active' => 1,
            'icon' => UploadedFile::fake()->image('yeni.webp', 80, 80),
        ])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($old);

        $icon = $service->fresh()->icon;
        $this->delete("/admin/hizmetler/{$service->id}")->assertRedirect('/admin/hizmetler');
        Storage::disk('public')->assertMissing($icon);
        $this->assertNull(Service::find($service->id));
    }

    public function test_duplicate_slug_is_rejected(): void
    {
        $this->admin()->post('/admin/hizmetler', [
            'title' => 'Araştırma', 'sort_order' => 1, 'summary' => 'x', 'icon' => UploadedFile::fake()->image('i.png'),
        ])->assertSessionHasErrors('slug');
    }

    public function test_approving_a_member_lets_them_log_in(): void
    {
        $member = Member::create([
            'full_name' => 'Bekleyen', 'institution' => 'Kurum', 'institution_type' => 'ngo', 'job_title' => 'Uzman',
            'email' => 'bekleyen@example.com', 'phone' => '05320000000', 'password' => 'Gizli1234',
        ]);

        $this->admin()->put("/admin/uyeler/{$member->id}", [
            'status' => 'active', 'full_name' => 'Bekleyen', 'institution' => 'Kurum', 'institution_type' => 'ngo',
            'job_title' => 'Uzman', 'email' => 'bekleyen@example.com', 'phone' => '05320000000',
        ])->assertSessionHasNoErrors();

        $this->post('/uye-girisi', ['email' => 'bekleyen@example.com', 'password' => 'Gizli1234'])->assertRedirect('/uye/panel');
    }

    public function test_settings_are_saved(): void
    {
        $values = Setting::pluck('value', 'key')->except('favicon')->all();
        $this->admin()->put('/admin/ayarlar', ['contact_phone' => '+90 312 111 11 11', 'map_url' => 'http://insecure.example'] + $values)
            ->assertSessionHasErrors('map_url');
        $this->put('/admin/ayarlar', ['contact_phone' => '+90 312 111 11 11'] + $values)->assertSessionHasNoErrors();

        $this->get('/iletisim')->assertSee('+90 312 111 11 11');
    }

    public function test_opening_inbox_message_marks_it_read(): void
    {
        $this->post('/iletisim', ['full_name' => 'A', 'email' => 'a@example.com', 'subject' => 'Konu', 'message' => 'Mesaj içeriği burada.', 'kvkk' => '1']);
        $message = ContactMessage::sole();

        $this->admin()->get("/admin/mesajlar/{$message->id}")->assertOk()->assertSee('Mesaj içeriği burada.');
        $this->assertTrue($message->fresh()->is_read);
        $this->put("/admin/mesajlar/{$message->id}", [])->assertForbidden();
    }
}
