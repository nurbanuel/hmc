<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PostResource extends Resource
{
    public function model(): string
    {
        return Post::class;
    }

    public function key(): string
    {
        return 'yazilar';
    }

    public function label(): string
    {
        return 'Çalışmalardan Notlar';
    }

    public function singular(): string
    {
        return 'Yazı';
    }

    public function group(): string
    {
        return 'İçerik';
    }

    public function query(): Builder
    {
        return Post::query()->latest('published_at');
    }

    public function columns(): array
    {
        return ['title' => 'Başlık', 'image' => 'Görsel', 'category' => 'Kategori', 'published_at' => 'Yayın Tarihi', 'is_active' => 'Durum'];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::text('title', 'Başlık', 200)->required(),
            Field::slug('slug', 'Sayfa adresi (slug)', 'title'),
            Field::text('category', 'Kategori', 100),
            Field::datetime('published_at', 'Yayın tarihi')->required()->help('İleri bir tarih seçerseniz yazı o tarihte yayınlanır.'),
            Field::image('image', 'Kapak görseli')->required()->help('Önerilen: 1200×800px, JPG/WEBP.'),
            Field::textarea('excerpt', 'Özet', 600)->required(),
            Field::content('content', 'İçerik'),
            Field::toggle('is_featured', 'Ana sayfada öne çıkar'),
            Field::toggle('is_active', 'Yayında'),
        ];
    }
}
