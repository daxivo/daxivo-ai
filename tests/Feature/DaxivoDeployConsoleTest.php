<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DaxivoDeployConsoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_deploy_console_rejects_missing_or_invalid_token(): void
    {
        config(['daxivo.deploy_token' => '']);
        $this->get('/_deploy')->assertForbidden();

        config(['daxivo.deploy_token' => 'secret-deploy-token-123']);
        $this->get('/_deploy')->assertForbidden();
        $this->get('/_deploy?token=wrong-token')->assertForbidden();
        $this->post('/_deploy/run', ['token' => 'wrong-token', 'command' => 'cache-clear'])->assertForbidden();
    }

    public function test_deploy_console_renders_and_runs_whitelisted_artisan_command(): void
    {
        config(['daxivo.deploy_token' => 'secret-deploy-token-123']);

        $this->get('/_deploy?token=secret-deploy-token-123')
            ->assertOk()
            ->assertSee('Daxivo Deploy &amp; Artisan Console', false)
            ->assertSee('Run Pending Migrations')
            ->assertSee('Clear All Caches');

        $this->post('/_deploy/run', [
            'token' => 'secret-deploy-token-123',
            'command' => 'cache-clear',
        ])->assertOk()
            ->assertSee("Executed 'Clear All Caches'");

        // Non-whitelisted command rejected
        $this->post('/_deploy/run', [
            'token' => 'secret-deploy-token-123',
            'command' => 'tinker',
        ])->assertOk()
            ->assertSee('Invalid or unsupported command requested.');
    }
}
