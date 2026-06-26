<?php

namespace Tests\Unit;

use App\Support\ActivityImageSync;
use PHPUnit\Framework\TestCase;

class ActivityImageSyncTest extends TestCase
{
    public function test_new_holiday_gallery_upload_becomes_cover(): void
    {
        $resolved = ActivityImageSync::resolveHolidayImages(
            uploaded: ['cms/activities/holidays/gallery/new.jpg', 'cms/activities/holidays/gallery/old.jpg'],
            legacyBundled: [],
            explicitCover: null,
            previousImages: ['cms/activities/holidays/gallery/old.jpg'],
        );

        $this->assertSame('cms/activities/holidays/gallery/new.jpg', $resolved['cover']);
        $this->assertSame([
            'cms/activities/holidays/gallery/new.jpg',
            'cms/activities/holidays/gallery/old.jpg',
        ], $resolved['images']);
    }

    public function test_explicit_holiday_cover_is_used_and_placed_first(): void
    {
        $resolved = ActivityImageSync::resolveHolidayImages(
            uploaded: ['cms/activities/holidays/gallery/a.jpg'],
            legacyBundled: [],
            explicitCover: 'cms/activities/holidays/cover.jpg',
            previousImages: ['cms/activities/holidays/gallery/a.jpg'],
        );

        $this->assertSame('cms/activities/holidays/cover.jpg', $resolved['cover']);
        $this->assertSame([
            'cms/activities/holidays/cover.jpg',
            'cms/activities/holidays/gallery/a.jpg',
        ], $resolved['images']);
    }

    public function test_new_routine_gallery_upload_becomes_first_image(): void
    {
        $images = ActivityImageSync::resolveRoutineImages(
            uploaded: ['cms/activities/routine/new.jpg', 'cms/activities/routine/old.jpg'],
            legacyBundled: [],
            previousImages: ['cms/activities/routine/old.jpg'],
        );

        $this->assertSame([
            'cms/activities/routine/new.jpg',
            'cms/activities/routine/old.jpg',
        ], $images);
    }
}
