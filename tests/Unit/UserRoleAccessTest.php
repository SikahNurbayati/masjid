<?php

namespace Tests\Unit;

use App\Filament\Clusters\Cms\CmsCluster;
use App\Filament\Clusters\KelolaAkun\KelolaAkunCluster;
use App\Filament\Clusters\Keuangan\KeuanganCluster;
use App\Filament\Clusters\Notifikasi\NotifikasiCluster;
use App\Models\User;
use App\Support\UserRole;
use Tests\TestCase;

class UserRoleAccessTest extends TestCase
{
    public function test_panel_roles_are_defined(): void
    {
        $this->assertSame(['admin', 'cms', 'finance', 'construction'], UserRole::panelRoles());
    }

    public function test_cms_user_can_access_cms_and_notifikasi_only(): void
    {
        $user = new User(['role' => UserRole::CMS]);
        $this->actingAs($user);

        $this->assertTrue(CmsCluster::canAccess());
        $this->assertTrue(NotifikasiCluster::canAccess());
        $this->assertFalse(KeuanganCluster::canAccess());
        $this->assertFalse(KelolaAkunCluster::canAccess());
    }

    public function test_finance_user_can_access_keuangan_only(): void
    {
        $user = new User(['role' => UserRole::FINANCE]);
        $this->actingAs($user);

        $this->assertFalse(CmsCluster::canAccess());
        $this->assertFalse(NotifikasiCluster::canAccess());
        $this->assertTrue(KeuanganCluster::canAccess());
        $this->assertTrue(UserRole::canAccessKeuanganUmum($user));
        $this->assertTrue(UserRole::canAccessKeuanganPembangunan($user));
        $this->assertFalse(KelolaAkunCluster::canAccess());
    }

    public function test_construction_user_can_access_keuangan_pembangunan_only(): void
    {
        $user = new User(['role' => UserRole::CONSTRUCTION]);
        $this->actingAs($user);

        $this->assertFalse(CmsCluster::canAccess());
        $this->assertFalse(NotifikasiCluster::canAccess());
        $this->assertTrue(KeuanganCluster::canAccess());
        $this->assertFalse(UserRole::canAccessKeuanganUmum($user));
        $this->assertTrue(UserRole::canAccessKeuanganPembangunan($user));
        $this->assertFalse(KelolaAkunCluster::canAccess());
    }

    public function test_full_admin_can_access_everything(): void
    {
        $user = new User(['role' => UserRole::ADMIN]);
        $this->actingAs($user);

        $this->assertTrue(CmsCluster::canAccess());
        $this->assertTrue(NotifikasiCluster::canAccess());
        $this->assertTrue(KeuanganCluster::canAccess());
        $this->assertTrue(UserRole::canAccessKeuanganUmum($user));
        $this->assertTrue(UserRole::canAccessKeuanganPembangunan($user));
        $this->assertTrue(KelolaAkunCluster::canAccess());
    }

    public function test_regular_user_cannot_access_panel(): void
    {
        $user = new User(['role' => 'user']);

        $this->assertFalse(UserRole::canAccessPanel($user));
        $this->assertFalse($user->canAccessPanel(filament()->getPanel('admin')));
    }

    public function test_dashboard_welcome_hint_matches_role_access(): void
    {
        $cms = new User(['role' => UserRole::CMS]);
        $finance = new User(['role' => UserRole::FINANCE]);
        $construction = new User(['role' => UserRole::CONSTRUCTION]);
        $admin = new User(['role' => UserRole::ADMIN]);

        $cmsHint = UserRole::dashboardWelcomeHint($cms);
        $financeHint = UserRole::dashboardWelcomeHint($finance);
        $constructionHint = UserRole::dashboardWelcomeHint($construction);
        $adminHint = UserRole::dashboardWelcomeHint($admin);

        $this->assertStringContainsString('konten website', $cmsHint);
        $this->assertStringContainsString('notifikasi', $cmsHint);
        $this->assertStringNotContainsString('keuangan', $cmsHint);

        $this->assertStringContainsString('keuangan', $financeHint);
        $this->assertStringNotContainsString('konten website', $financeHint);
        $this->assertStringNotContainsString('notifikasi', $financeHint);

        $this->assertStringContainsString('pembangunan', $constructionHint);
        $this->assertStringNotContainsString('konten website', $constructionHint);

        $this->assertStringContainsString('konten website', $adminHint);
        $this->assertStringContainsString('keuangan', $adminHint);
        $this->assertStringContainsString('notifikasi', $adminHint);
        $this->assertStringContainsString('akun panel', $adminHint);
    }
}
