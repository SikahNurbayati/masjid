<?php

namespace Tests\Unit;

use App\Support\PanelEntry;
use Tests\TestCase;

class PanelEntryTest extends TestCase
{
    public function test_entry_not_granted_by_default(): void
    {
        $this->assertFalse(PanelEntry::isGranted());
    }

    public function test_grant_sets_session_flag(): void
    {
        PanelEntry::grant();

        $this->assertTrue(PanelEntry::isGranted());
    }

    public function test_revoke_clears_session_flag(): void
    {
        PanelEntry::grant();
        PanelEntry::revoke();

        $this->assertFalse(PanelEntry::isGranted());
    }
}
