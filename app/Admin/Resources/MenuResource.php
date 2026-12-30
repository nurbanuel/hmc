<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MenuResource extends Resource
{
    public function model(): string
    {
        return MenuItem::class;
    }

    public function key(): string
    {
        return 'menuler';
    }

    public function label(): string
    {
        return 'Menü Bağlantıları';
    }

    public function singular(): string
    {
        return 'Menü Bağlantısı';
    }

    public function group(): string
    {
        return 'İçerik';
    }

    public function description(): string
    {
        return 'Header ve footer menülerindeki bağlantılar. Sıra numarası küçük olan önce gösterilir.';
    }

    public function query(): Builder
    {
        return MenuItem::query()->orderBy('location')->orderBy('sort_order');
    }

    public function columns(): array
    {
        return ['label' => 'Başlık', 'url' => 'Bağlantı', 'location' => 'Menü', 'sort_order' => 'Sıra', 'is_active' => 'Durum'];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('label', 'Başlık', 80)->required(),
            Field::link('url', 'Bağlantı')->required()->help('Örn: /hizmetler veya https://…'),
            Field::select('location', 'Menü', ['header' => 'Üst menü (Header)', 'footer' => 'Alt menü (Footer)'])->required(),
            Field::number('sort_order', 'Sıra')->required(),
            Field::toggle('new_tab', 'Yeni sekmede aç'),
            Field::toggle('is_active', 'Menüde göster'),
        ];
    }
}
