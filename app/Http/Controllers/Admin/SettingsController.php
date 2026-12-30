<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Field;
use App\Admin\FormHandler;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __construct(private readonly FormHandler $form) {}

    public function edit(): View
    {
        return view('admin.settings', [
            'fields' => $this->fields(),
            'values' => Setting::pluck('value', 'key')->all(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $fields = $this->fields();
        $before = Setting::pluck('value', 'key')->all();
        $data = $this->form->handle($request, $fields, current: $before);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }
        $this->form->cleanup($fields, $before, $data + $before);

        return to_route('admin.settings.edit')->with('success', 'Ayarlar kaydedildi.');
    }

    /** @return Field[] */
    private function fields(): array
    {
        return [
            Field::text('site_title', 'Site başlığı (tarayıcı sekmesi)', 150)->required()->wide(),
            Field::textarea('meta_description', 'Site açıklaması (arama motorları)', 300),
            Field::image('favicon', 'Favicon')->help('Kare PNG önerilir (en az 64×64px).'),
            Field::text('contact_phone', 'Telefon', 40),
            Field::email('contact_email', 'E-posta'),
            Field::text('working_hours', 'Çalışma saatleri', 120),
            Field::textarea('contact_address', 'Adres', 300),
            Field::externalUrl('map_url', 'Google Haritalar yerleştirme (embed) adresi')->wide()->help('Google Haritalar → Paylaş → Harita yerleştir bölümündeki src adresi (https://…).'),
            Field::externalUrl('linkedin_url', 'LinkedIn adresi'),
            Field::externalUrl('instagram_url', 'Instagram adresi'),
            Field::externalUrl('x_url', 'X (Twitter) adresi'),
        ];
    }
}
