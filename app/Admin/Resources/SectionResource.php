<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Section;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SectionResource extends Resource
{
    public function model(): string
    {
        return Section::class;
    }

    public function key(): string
    {
        return 'bolumler';
    }

    public function label(): string
    {
        return 'Başlık Alanları';
    }

    public function singular(): string
    {
        return 'Başlık Alanı';
    }

    public function group(): string
    {
        return 'İçerik';
    }

    public function canCreate(): bool
    {
        return false;
    }

    public function canDelete(): bool
    {
        return false;
    }

    public function searchColumn(): ?string
    {
        return 'name';
    }

    public function title(Model $record): string
    {
        return $record->name;
    }

    public function description(): string
    {
        return 'Header, footer, ana sayfa bölümleri ve iç sayfaların başlık alanlarını buradan düzenleyebilirsiniz.';
    }

    public function query(): Builder
    {
        return Section::query()->orderBy('sort_order')->orderBy('id');
    }

    public function columns(): array
    {
        return ['name' => 'Alan', 'group' => 'Grup', 'title' => 'Başlık', 'is_active' => 'Durum'];
    }

    public function fields(?Model $record = null): array
    {
        $slug = $record?->slug;
        $fields = match (true) {
            $slug === 'topbar' => [
                Field::text('title', 'Kurum adı (kalın)')->required(),
                Field::text('subtitle', 'Slogan'),
            ],
            $slug === 'header' => [
                Field::image('image', 'Logo')->required()->help('Önerilen: şeffaf arka planlı PNG/WEBP, en az 300px genişlik.'),
                Field::text('title', 'Logo alternatif metni')->required(),
                Field::text('subtitle', 'Mobil menü butonu metni')->required(),
            ],
            $slug === 'footer' => [
                Field::text('title', 'Firma unvanı')->required(),
            ],
            $slug === 'cta' => [
                Field::text('title', 'Başlık')->required(),
                Field::textarea('body', 'Açıklama'),
            ],
            $slug === 'hero' => [
                Field::text('title', 'Ana başlık')->required(),
                Field::text('subtitle', 'Alt başlık'),
                Field::textarea('body', 'Açıklama'),
                Field::image('image', 'Arka plan görseli')->help('Önerilen: 1600×900px, JPG/WEBP.'),
            ],
            in_array($slug, ['monitoring', 'regulation'], true) => [
                Field::text('title', 'Başlık')->required(),
                Field::textarea('body', 'Açıklama'),
                Field::image('icon', 'İkon')->help('PNG/WEBP, kart arka planıyla uyumlu ikon görseli.'),
            ],
            in_array($slug, ['services', 'process', 'notes'], true) => [
                Field::text('title', 'Bölüm başlığı')->required(),
            ],
            default => [
                Field::text('title', 'Sayfa başlığı')->required(),
                Field::text('subtitle', 'Alt başlık'),
                Field::textarea('body', 'Giriş metni'),
                Field::image('image', 'Başlık arka plan görseli')->help('Boş bırakılırsa ana sayfa hero görseli kullanılır.'),
            ],
        };

        if ($slug !== 'header') {
            $fields[] = Field::toggle('is_active', 'Bu alanı sitede göster');
        }

        return $fields;
    }
}
