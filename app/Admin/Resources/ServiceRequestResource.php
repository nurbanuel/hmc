<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Enums\RequestStatus;
use App\Models\Service;
use App\Models\ServiceRequest;
use Illuminate\Database\Eloquent\Model;

class ServiceRequestResource extends InboxResource
{
    public function model(): string
    {
        return ServiceRequest::class;
    }

    public function key(): string
    {
        return 'talepler';
    }

    public function label(): string
    {
        return 'Hizmet Talepleri';
    }

    public function singular(): string
    {
        return 'Hizmet Talebi';
    }

    public function columns(): array
    {
        return ['full_name' => 'Ad Soyad', 'institution' => 'Kurum', 'subject' => 'Konu', 'status' => 'Durum', 'created_at' => 'Tarih'];
    }

    public function fields(?Model $record = null): array
    {
        return [
            Field::select('status', 'Talep durumu', RequestStatus::options())->required(),
            Field::readonly('created_at', 'Gönderim tarihi'),
            Field::readonly('full_name', 'Ad Soyad'),
            Field::readonly('institution', 'Kurum'),
            Field::readonly('job_title', 'Unvan'),
            Field::readonly('email', 'E-posta'),
            Field::readonly('phone', 'Telefon'),
            Field::readonly('service_id', 'Hizmet')->choices(Service::pluck('title', 'id')->all()),
            Field::readonly('subject', 'Konu'),
            Field::readonly('message', 'Mesaj'),
        ];
    }
}
