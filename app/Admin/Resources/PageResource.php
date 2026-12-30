<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Page;
use Illuminate\Database\Eloquent\Model;

class PageResource extends Resource
{
    public function model(): string
    {
        return Page::class;
    }

    public function key(): string
    {
        return 'sayfalar';
    }

    public function label(): string
    {
        return 'Sayfalar';
    }

    public function singular(): string
    {
        return 'Sayfa';
    }

    public function group(): string
    {
        return 'İçerik';
    }

    public function description(): string
    {
        return 'Kurumsal, Gizlilik, KVKK gibi metin sayfaları. Yeni sayfalar /sayfa/adres bağlantısında yayınlanır (“kurumsal” sayfası /kurumsal adresindedir).';
    }

    public function columns(): array
    {
        return ['title' => 'Sayfa', 'slug' => 'Adres', 'is_active' => 'Durum'];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('title', 'Sayfa başlığı', 200)->required(),
            Field::slug('slug', 'Sayfa adresi (slug)', 'title'),
            Field::text('subtitle', 'Alt başlık')->wide(),
            Field::image('image', 'Görsel')->help('İsteğe bağlı. Kurumsal sayfada yan sütunda gösterilir.'),
            Field::content('content', 'İçerik'),
            Field::toggle('is_active', 'Yayında'),
        ];
    }
}
