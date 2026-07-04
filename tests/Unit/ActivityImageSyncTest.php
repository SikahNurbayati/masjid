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
            legacyBundled: ['img/kegiatan1.jpg'],
            previousImages: ['img/kegiatan1.jpg', 'cms/activities/routine/old.jpg'],
        );

        $this->assertSame([
            'cms/activities/routine/new.jpg',
            'cms/activities/routine/old.jpg',
        ], $images);
    }

    public function test_legacy_bundled_used_only_when_gallery_empty(): void
    {
        $images = ActivityImageSync::resolveRoutineImages(
            uploaded: [],
            legacyBundled: ['img/kegiatan1.jpg'],
            previousImages: ['img/kegiatan1.jpg'],
        );

        $this->assertSame(['img/kegiatan1.jpg'], $images);
    }

    public function test_cover_prefers_cms_path_over_bundled_default(): void
    {
        $cover = ActivityImageSync::coverStoredPath(null, [
            'img/kegiatan1.jpg',
            'cms/activities/routine/live.jpg',
        ]);

        $this->assertSame('cms/activities/routine/live.jpg', $cover);
    }

    public function test_display_paths_hide_bundled_defaults_when_cms_exists(): void
    {
        $paths = ActivityImageSync::displayStoredPaths([
            'img/kegiatan1.jpg',
            'img/kegiatan2.jpg',
            'cms/activities/routine/a.jpg',
            'cms/activities/routine/b.jpg',
        ]);

        $this->assertSame([
            'cms/activities/routine/a.jpg',
            'cms/activities/routine/b.jpg',
        ], $paths);
    }

    public function test_display_paths_keep_bundled_when_no_cms_uploads(): void
    {
        $paths = ActivityImageSync::displayStoredPaths([
            'img/kegiatan1.jpg',
            'img/kegiatan2.jpg',
        ]);

        $this->assertSame([
            'img/kegiatan1.jpg',
            'img/kegiatan2.jpg',
        ], $paths);
    }
}
