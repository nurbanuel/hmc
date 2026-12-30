<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Model;

class ContactMessageResource extends InboxResource
{
    public function model(): string
    {
        return ContactMessage::class;
    }

    public function key(): string
    {
        return 'mesajlar';
    }

    public function label(): string
    {
        return 'İletişim Mesajları';
    }

    public function singular(): string
    {
        return 'Mesaj';
    }

    public function isReadonly(): bool
    {
        return true;
    }

    public function columns(): array
    {
        return ['full_name' => 'Ad Soyad', 'email' => 'E-posta', 'subject' => 'Konu', 'is_read' => 'Durum', 'created_at' => 'Tarih'];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::readonly('created_at', 'Gönderim tarihi'),
            Field::readonly('full_name', 'Ad Soyad'),
            Field::readonly('email', 'E-posta'),
            Field::readonly('phone', 'Telefon'),
            Field::readonly('subject', 'Konu'),
            Field::readonly('message', 'Mesaj'),
        ];
    }
}
