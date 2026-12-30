<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ServiceResource extends Resource
{
    public function model(): string
    {
        return Service::class;
    }

    public function key(): string
    {
        return 'hizmetler';
    }

    public function label(): string
    {
        return 'Hizmetler';
    }

    public function singular(): string
    {
        return 'Hizmet';
    }

    public function group(): string
    {
        return 'İçerik';
    }

    public function query(): Builder
    {
        return Service::query()->orderBy('sort_order');
    }

    public function columns(): array
    {
        return ['title' => 'Hizmet', 'icon' => 'İkon', 'sort_order' => 'Sıra', 'is_active' => 'Durum'];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('title', 'Hizmet adı', 150)->required(),
            Field::slug('slug', 'Sayfa adresi (slug)', 'title'),
            Field::image('icon', 'İkon')->required()->help('PNG/WEBP, kare veya yatay ikon görseli.'),
            Field::number('sort_order', 'Sıra')->required(),
            Field::textarea('summary', 'Kısa açıklama (ana sayfa ve listeler)', 500)->required(),
            Field::content('content', 'Detay sayfası içeriği'),
            Field::toggle('is_active', 'Yayında'),
        ];
    }
}
