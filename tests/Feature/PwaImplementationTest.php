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
        $this->assertSame('HOMEOCARE', $manifest['short_name']);
        $this->assertSame('/', $manifest['start_url']);
        $this->assertSame('standalone', $manifest['display']);
        $this->assertSame('#16766D', $manifest['theme_color']);
        $this->assertSame('#F7F5EF', $manifest['background_color']);

        $purposes = array_column($manifest['icons'], 'purpose');
        $this->assertContains('any', $purposes);
        $this->assertContains('maskable', $purposes);

        $this->assertFileExists(public_path('icons/icon-192x192.png'));
        $this->assertFileExists(public_path('icons/icon-512x512.png'));
    }

    public function test_service_worker_excludes_all_sensitive_routes_and_supports_versioning(): void
    {
        $swPath = public_path('sw.js');
        $this->assertFileExists($swPath);

        $sw = file_get_contents($swPath);
        $this->assertStringContainsString("CACHE_VERSION = 'homeocare-static-v2'", $sw);
        $this->assertStringContainsString('caches.delete(key)', $sw);
        $this->assertStringContainsString("'/offline'", $sw);
        $this->assertStringContainsString("'/admin'", $sw);
        $this->assertStringContainsString("'/doctor'", $sw);
        $this->assertStringContainsString("'/patient'", $sw);
        $this->assertStringContainsString("'/livewire'", $sw);
        $this->assertStringContainsString("'/verification-documents'", $sw);
        $this->assertStringContainsString("'/payment-proofs'", $sw);
        $this->assertStringContainsString("'/prescriptions'", $sw);
        $this->assertStringContainsString("'/clinic-receipts'", $sw);
        $this->assertStringContainsString("'/login'", $sw);
        $this->assertStringContainsString("'/reset-password'", $sw);
        $this->assertStringContainsString("'/api'", $sw);
        $this->assertStringContainsString("no-store", $sw);
    }

    public function test_offline_page_and_pwa_install_experience_render_correctly(): void
    {
        $this->get('/offline')
            ->assertOk()
            ->assertSee("You're currently offline.", false)
            ->assertSee('Please reconnect to the internet to access your appointments, consultations, prescriptions and account.')
            ->assertSee('Retry Connection')
            ->assertSee("addEventListener('online'", false);

        $this->get('/')
            ->assertOk()
            ->assertSee('/manifest.webmanifest', false)
            ->assertSee('theme-color', false)
            ->assertSee("navigator.serviceWorker.register('/sw.js'", false)
            ->assertSee('beforeinstallprompt', false)
            ->assertSee('appinstalled', false)
            ->assertSee('display-mode: standalone', false);
    }
}
