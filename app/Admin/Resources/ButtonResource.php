<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Button;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ButtonResource extends Resource
{
    public function model(): string
    {
        return Button::class;
    }

    public function key(): string
    {
        return 'butonlar';
    }

    public function label(): string
    {
        return 'Butonlar';
    }

    public function singular(): string
    {
        return 'Buton';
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

    public function title(Model $record): string
    {
        return "{$record->name} — {$record->location}";
    }

    public function description(): string
    {
        return 'Sitedeki her butonun metnini, bağlantısını ve görünürlüğünü yönetin.';
    }

    public function query(): Builder
    {
        return Button::query()->orderBy('sort_order');
    }

    public function columns(): array
    {
        return ['name' => 'Buton', 'location' => 'Konum', 'label' => 'Metin', 'url' => 'Bağlantı', 'is_active' => 'Durum'];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::readonly('location', 'Konum'),
            Field::text('label', 'Buton metni', 80)->required(),
            Field::link('url', 'Bağlantı')->required()->help('Site içi için /sayfa-adi, dış bağlantı için https://… yazın.'),
            Field::toggle('new_tab', 'Yeni sekmede aç'),
            Field::toggle('is_active', 'Butonu göster'),
        ];
    }
}
