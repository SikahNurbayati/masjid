<?php

namespace Tests\Unit;

use App\Http\Middleware\BlockLegacyAdminPath;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Tests\TestCase;

class BlockLegacyAdminPathTest extends TestCase
{
    public function test_legacy_admin_path_returns_404_when_panel_path_changed(): void
    {
        config(['masjid.admin_panel_path' => 'panel-rahasia']);

        $middleware = new BlockLegacyAdminPath;

        $this->expectException(\Symfony\Component\HttpKernel\Exception\NotFoundHttpException::class);

        $middleware->handle(Request::create('/admin/login', 'GET'), fn (): Response => new Response('ok'));
    }

    public function test_legacy_admin_path_allowed_when_panel_still_admin(): void
    {
        config(['masjid.admin_panel_path' => 'admin']);

        $middleware = new BlockLegacyAdminPath;

        $response = $middleware->handle(Request::create('/admin/login', 'GET'), fn (): Response => new Response('ok'));

        $this->assertSame('ok', $response->getContent());
    }
}
