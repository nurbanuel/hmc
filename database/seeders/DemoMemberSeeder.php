<?php

namespace Database\Seeders;

use App\Enums\InstitutionType;
use App\Enums\MemberStatus;
use App\Enums\ProjectStatus;
use App\Models\Member;
use Illuminate\Database\Seeder;

/**
 * Active demo member with sample projects to preview the "Danışmanlık İzleme" panel.
 */
class DemoMemberSeeder extends Seeder
{
    public function run(): void
    {
        $member = Member::create([
            'full_name' => 'Örnek Üye',
            'institution' => 'Örnek Belediyesi',
            'institution_type' => InstitutionType::Municipality,
            'job_title' => 'Strateji Geliştirme Müdürü',
            'email' => 'uye@hmc.local',
            'phone' => '+90 312 000 00 01',
            'password' => 'Uye12345!',
            'status' => MemberStatus::Active,
            'kvkk_accepted_at' => now(),
        ]);

        $member->projects()->createMany([
            ['title' => '2027–2031 Stratejik Plan Hazırlığı', 'description' => 'Paydaş analizi, durum analizi ve hedef–gösterge setinin hazırlanması.', 'status' => ProjectStatus::InProgress, 'progress' => 60, 'start_date' => '2026-10-01', 'end_date' => '2027-02-28', 'last_update' => 'Paydaş anketleri tamamlandı, çalıştay takvimi paylaşıldı.'],
            ['title' => 'İç Kontrol Eylem Planı', 'description' => 'Kurumsal risk kayıtlarının oluşturulması ve eylem planının güncellenmesi.', 'status' => ProjectStatus::Planning, 'progress' => 15, 'start_date' => '2027-01-05', 'end_date' => '2027-04-30', 'last_update' => 'Başlangıç toplantısı için tarih bekleniyor.'],
            ['title' => 'Yönetici Geliştirme Eğitimi', 'description' => 'Birim müdürlerine yönelik 4 modüllü eğitim programı.', 'status' => ProjectStatus::Completed, 'progress' => 100, 'start_date' => '2026-06-01', 'end_date' => '2026-09-15', 'last_update' => 'Program tamamlandı, değerlendirme raporu iletildi.'],
        ]);
    }
}
