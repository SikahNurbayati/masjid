<?php

namespace Tests\Unit;

use App\Models\User;
use App\Support\PanelUserAccess;
use App\Support\UserRole;
use Tests\TestCase;

class PanelUserAccessTest extends TestCase
{
    public function test_full_admin_can_assign_all_roles(): void
    {
        $admin = new User(['role' => UserRole::ADMIN]);

        $this->assertTrue(PanelUserAccess::canManage($admin));
        $this->assertSame(UserRole::labels(), PanelUserAccess::assignableRoles($admin));
    }

    public function test_finance_admin_cannot_manage_panel_users(): void
    {
        $finance = new User(['role' => UserRole::FINANCE]);
        $finance->id = 1;
        $otherFinance = new User(['role' => UserRole::FINANCE]);
        $otherFinance->id = 2;

        $this->assertFalse(PanelUserAccess::canManage($finance));
        $this->assertSame([], PanelUserAccess::assignableRoles($finance));
        $this->assertFalse(PanelUserAccess::canManageUser($finance, $otherFinance));
    }

    public function test_cms_admin_cannot_manage_panel_users(): void
    {
        $cms = new User(['role' => UserRole::CMS]);

        $this->assertFalse(PanelUserAccess::canManage($cms));
        $this->assertSame([], PanelUserAccess::assignableRoles($cms));
    }
}
