<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\ProcessStep;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ProcessStepResource extends Resource
{
    public function model(): string
    {
        return ProcessStep::class;
    }

    public function key(): string
    {
        return 'surec-adimlari';
    }

    public function label(): string
    {
        return 'Çalışma Adımları';
    }

    public function singular(): string
    {
        return 'Adım';
    }

    public function group(): string
    {
        return 'İçerik';
    }

    public function description(): string
    {
        return '“Nasıl Çalışıyoruz?” bölümündeki adımlar.';
    }

    public function query(): Builder
    {
        return ProcessStep::query()->orderBy('sort_order');
    }

    public function columns(): array
    {
        return ['title' => 'Adım', 'icon' => 'İkon', 'description' => 'Açıklama', 'sort_order' => 'Sıra', 'is_active' => 'Durum'];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('title', 'Adım adı', 100)->required(),
            Field::image('icon', 'İkon')->required()->help('Yuvarlak çerçeveli ikon görseli (PNG/WEBP).'),
            Field::number('sort_order', 'Sıra')->required(),
            Field::text('description', 'Kısa açıklama')->required()->wide(),
            Field::textarea('detail', 'Detaylı açıklama (Nasıl Çalışıyoruz sayfası)'),
            Field::toggle('is_active', 'Yayında'),
        ];
    }
}
