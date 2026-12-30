<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Enums\RequestStatus;
use App\Models\SubscriptionRequest;
use Illuminate\Database\Eloquent\Model;

class SubscriptionRequestResource extends InboxResource
{
    public function model(): string
    {
        return SubscriptionRequest::class;
    }

    public function key(): string
    {
        return 'abonelik-talepleri';
    }

    public function label(): string
    {
        return 'Abonelik Talepleri';
    }

    public function singular(): string
    {
        return 'Abonelik Talebi';
    }

    public function columns(): array
    {
        return ['institution' => 'Kurum', 'contact_name' => 'Yetkili', 'plan' => 'Dönem', 'user_count' => 'Kullanıcı', 'status' => 'Durum', 'created_at' => 'Tarih'];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::select('status', 'Talep durumu', RequestStatus::options())->required(),
            Field::readonly('created_at', 'Gönderim tarihi'),
            Field::readonly('institution', 'Kurum'),
            Field::readonly('institution_type', 'Kurum türü'),
            Field::readonly('contact_name', 'Yetkili'),
            Field::readonly('job_title', 'Unvan'),
            Field::readonly('email', 'E-posta'),
            Field::readonly('phone', 'Telefon'),
            Field::readonly('user_count', 'Kullanıcı sayısı'),
            Field::readonly('plan', 'Abonelik dönemi'),
            Field::readonly('message', 'Not'),
        ];
    }
}
