<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PwaImplementationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pwa_manifest_and_icons_are_valid_and_present(): void
    {
        $manifestPath = public_path('manifest.webmanifest');
        $this->assertFileExists($manifestPath);

        $manifest = json_decode(file_get_contents($manifestPath), true);
        $this->assertIsArray($manifest);
        $this->assertSame('HOMEOCARE Pakistan', $manifest['name']);
        $this->assertSame('standalone', $manifest['display']);
        $this->assertSame('#16766D', $manifest['theme_color']);

        $this->assertFileExists(public_path('icons/icon-192x192.png'));
        $this->assertFileExists(public_path('icons/icon-512x512.png'));
    }

    public function test_service_worker_excludes_sensitive_routes_and_includes_offline_fallback(): void
    {
        $swPath = public_path('sw.js');
        $this->assertFileExists($swPath);

        $sw = file_get_contents($swPath);
        $this->assertStringContainsString("'/offline'", $sw);
        $this->assertStringContainsString("'/admin'", $sw);
        $this->assertStringContainsString("'/doctor'", $sw);
        $this->assertStringContainsString("'/patient'", $sw);
        $this->assertStringContainsString("'/livewire'", $sw);
        $this->assertStringContainsString("'/verification-documents'", $sw);
        $this->assertStringContainsString("'/payment-proofs'", $sw);
    }

    public function test_offline_page_and_pwa_layout_tags_render_correctly(): void
    {
        $this->get('/offline')
            ->assertOk()
            ->assertSee('You Are Currently Offline')
            ->assertSee('Retry Connection');

        $this->get('/')
            ->assertOk()
            ->assertSee('/manifest.webmanifest', false)
            ->assertSee('theme-color', false)
            ->assertSee("navigator.serviceWorker.register('/sw.js')", false);
    }
}
