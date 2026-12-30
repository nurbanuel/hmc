<?php

namespace Tests\Feature;

use App\Enums\MemberStatus;
use App\Models\Member;
use Tests\TestCase;

class MemberAreaTest extends TestCase
{
    public function test_registration_creates_pending_member_who_cannot_log_in(): void
    {
        $this->post('/uye-ol', [
            'full_name' => 'Yeni Üye', 'phone' => '05320000000', 'institution' => 'Örnek Ajans', 'institution_type' => 'development_agency',
            'job_title' => 'Uzman', 'email' => 'Yeni@Example.com', 'password' => 'Gizli1234', 'password_confirmation' => 'Gizli1234', 'kvkk' => '1',
        ])->assertRedirect('/uye-girisi');

        $member = Member::where('email', 'yeni@example.com')->sole();
        $this->assertSame(MemberStatus::Pending, $member->status);

        $this->post('/uye-girisi', ['email' => 'yeni@example.com', 'password' => 'Gizli1234'])->assertSessionHas('error');
        $this->assertGuest('member');
    }

    public function test_active_member_sees_projects_and_full_regulation(): void
    {
        $this->post('/uye-girisi', ['email' => 'uye@hmc.local', 'password' => 'Uye12345!'])->assertRedirect('/uye/panel');

        $this->get('/uye/panel')->assertOk()->assertSee('2027–2031 Stratejik Plan Hazırlığı');
        $this->get('/mevzuat-takip-sistemi/kamu-ic-kontrol-standartlarina-iliskin-guncelleme')->assertSee('Kurumlar İçin Yapılması Gerekenler');
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->post('/uye-girisi', ['email' => 'uye@hmc.local', 'password' => 'yanlis'])->assertSessionHasErrors('email');
        $this->assertGuest('member');
    }

    public function test_member_updates_profile_and_password(): void
    {
        $member = Member::where('email', 'uye@hmc.local')->sole();
        $this->actingAs($member, 'member');

        $this->put('/uye/profil', ['full_name' => 'Güncel Ad', 'phone' => '05320000001', 'institution' => 'Yeni Kurum', 'institution_type' => 'public', 'job_title' => 'Müdür'])
            ->assertSessionHasNoErrors();
        $this->assertSame('Güncel Ad', $member->fresh()->full_name);

        $this->put('/uye/sifre', ['current_password' => 'yanlis', 'password' => 'YeniSifre1', 'password_confirmation' => 'YeniSifre1'])
            ->assertSessionHasErrors('current_password');
        $this->put('/uye/sifre', ['current_password' => 'Uye12345!', 'password' => 'YeniSifre1', 'password_confirmation' => 'YeniSifre1'])
            ->assertSessionHasNoErrors();
    }

    public function test_deactivated_member_is_logged_out(): void
    {
        $member = Member::where('email', 'uye@hmc.local')->sole();
        $member->update(['status' => MemberStatus::Passive]);

        $this->actingAs($member, 'member')->get('/uye/panel')->assertRedirect('/uye-girisi');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/uye/panel')->assertRedirect('/uye-girisi');
    }
}
