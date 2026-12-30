<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Regulation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RegulationResource extends Resource
{
    public function model(): string
    {
        return Regulation::class;
    }

    public function key(): string
    {
        return 'mevzuat';
    }

    public function label(): string
    {
        return 'Mevzuat Kayıtları';
    }

    public function singular(): string
    {
        return 'Mevzuat Kaydı';
    }

    public function group(): string
    {
        return 'İçerik';
    }

    public function query(): Builder
    {
        return Regulation::query()->latest('published_at');
    }

    public function columns(): array
    {
        return ['title' => 'Başlık', 'category' => 'Kategori', 'reference_no' => 'Sayı', 'published_at' => 'Yayım', 'is_active' => 'Durum'];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('title', 'Başlık')->required()->wide(),
            Field::slug('slug', 'Sayfa adresi (slug)', 'title'),
            Field::text('category', 'Kategori', 100)->required(),
            Field::text('reference_no', 'Resmî Gazete sayısı / referans', 120),
            Field::date('published_at', 'Yayım tarihi')->required(),
            Field::textarea('summary', 'Özet (herkese açık)')->required(),
            Field::content('content', 'Uzman değerlendirmesi (yalnızca üyeler görür)'),
            Field::toggle('is_active', 'Yayında'),
        ];
    }
}
