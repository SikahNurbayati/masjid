<?php

namespace Tests\Unit;

use App\Filament\Clusters\Cms\Pages\ManageProfilSejarah;
use Tests\TestCase;

class ProfileMissionsFormTest extends TestCase
{
    public function test_normalize_missions_for_form_accepts_strings_and_legacy_rows(): void
    {
        $normalized = ManageProfilSejarah::normalizeMissionsForForm([
            'Menyelenggarakan ibadah yang khusyuk',
            ['line' => 'Meningkatkan literasi keislaman'],
            '[object Object]',
            ['line' => ''],
        ]);

        $this->assertSame([
            'Menyelenggarakan ibadah yang khusyuk',
            'Meningkatkan literasi keislaman',
        ], $normalized);
    }
}
