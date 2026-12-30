<?php

namespace Tests\Feature;

use App\Models\Api;
use App\Models\AuthConfig;
use App\Models\Lead;
use App\Models\Organization;
use App\Models\Role;
use App\Models\SpecFile;
use App\Models\User;
use App\Models\Workspace;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DaxivoCrudAndPublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_without_demo_placeholders(): void
    {
        $paths = [
            '/',
            '/platform',
            '/security',
            '/products',
            '/use-cases/api-developers',
            '/use-cases/integration-engineers',
            '/use-cases/platform-teams',
            '/use-cases/saas-companies',
            '/plans',
            '/about',
            '/contact',
            '/faqs',
            '/blog',
            '/blog/ai-powered-api-governance',
            '/blog/faster-partner-onboarding-daxivo-console',
            '/blog/zero-surprise-api-deprecations',
            '/documentation',
            '/technology-showcase',
            '/nim-demo',
            '/legal/privacy',
            '/legal/terms',
            '/legal/cookies',
            '/legal/accessibility',
            '/sitemap.xml',
        ];

        foreach ($paths as $path) {
            $res = $this->get($path);
            $res->assertOk();
            $body = strtolower(strip_tags($res->getContent()));
            $this->assertStringNotContainsString('halden', $body, "Found visible 'halden' on {$path}");
            $this->assertStringNotContainsString('lorem', $body, "Found 'lorem' on {$path}");
        }

        $this->get('/products/api-portfolio')->assertRedirect(route('products.index') . '#api-portfolio');
        $this->get('/careers')->assertNotFound();
    }

    public function test_contact_form_persists_lead_and_blocks_honeypot(): void
    {
        $this->post('/contact', [
            'name' => 'Test User',
            'work_email' => 'test@example.com',
            'company' => 'Example Co',
            'team_size' => '11-50',
            'message' => 'Interested in a demo.',
            'consent_given' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'work_email' => 'test@example.com',
            'company' => 'Example Co',
        ]);

        // Honeypot filled -> ignored
        $this->post('/contact', [
            'name' => 'Bot',
            'work_email' => 'bot@example.com',
            'company' => 'Bot Co',
            'message' => 'Spam',
            'consent_given' => '1',
            'website_url' => 'http://spam.example.com',
        ])->assertRedirect();

        $this->assertNull(Lead::where('work_email', 'bot@example.com')->first());
    }

    public function test_contact_form_enforces_turnstile_when_configured(): void
    {
        config([
            'daxivo.turnstile_site_key' => 'test-site-key',
            'daxivo.turnstile_secret_key' => 'test-secret-key',
        ]);

        // Missing token rejected
        $this->post('/contact', [
            'name' => 'Turnstile User',
            'work_email' => 'turnstile@example.com',
            'company' => 'Turnstile Co',
            'message' => 'Testing Turnstile.',
            'consent_given' => '1',
        ])->assertSessionHasErrors('cf-turnstile-response');

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true], 200),
        ]);

        $this->post('/contact', [
            'name' => 'Turnstile User',
            'work_email' => 'turnstile@example.com',
            'company' => 'Turnstile Co',
            'message' => 'Testing Turnstile.',
            'consent_given' => '1',
            'cf-turnstile-response' => 'valid-mock-token',
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', ['work_email' => 'turnstile@example.com']);
    }

    public function test_spec_file_upload_download_and_masked_auth_config(): void
    {
        Storage::fake('local');
        $this->seed(RoleSeeder::class);

        $org = Organization::create(['name' => 'Org', 'slug' => 'org']);
        $ws = Workspace::create(['organization_id' => $org->id, 'name' => 'WS', 'slug' => 'ws']);
        $role = Role::where('slug', 'administrator')->firstOrFail();

        $admin = User::factory()->create([
            'organization_id' => $org->id,
            'role_id' => $role->id,
            'current_workspace_id' => $ws->id,
            'is_active' => true,
        ]);
        $admin->workspaces()->attach($ws->id);

        $api = Api::create([
            'workspace_id' => $ws->id,
            'name' => 'Payments API',
            'slug' => 'payments-api',
            'category' => 'REST',
            'lifecycle_status' => 'active',
        ]);

        // Auth config secret is encrypted and never displayed in full
        $this->actingAs($admin)->post("/app/apis/{$api->id}/auth-configs", [
            'name' => 'Prod Key',
            'auth_type' => 'bearer',
            'secret_value' => 'super-secret-plaintext-token-98765',
        ])->assertRedirect();

        $cfg = AuthConfig::firstOrFail();
        $this->assertEquals('super-secret-plaintext-token-98765', $cfg->encrypted_value);

        $this->actingAs($admin)->get("/app/apis/{$api->id}")
            ->assertOk()
            ->assertDontSee('super-secret-plaintext-token-98765')
            ->assertSee('(encrypted)');

        // Spec file upload and download
        $file = UploadedFile::fake()->create('openapi.yaml', 12, 'text/yaml');
        $this->actingAs($admin)->post('/app/specifications', [
            'api_id' => $api->id,
            'file' => $file,
        ])->assertRedirect();

        $spec = SpecFile::firstOrFail();
        Storage::disk('local')->assertExists($spec->storage_path);

        $this->actingAs($admin)->get("/app/specifications/{$spec->id}/download")
            ->assertOk();

        // Tests & Usage pages render cleanly
        $this->actingAs($admin)->get('/app/tests')->assertOk();
        $this->actingAs($admin)->post('/app/tests', [
            'api_id' => $api->id,
            'title' => 'Verify checkout token',
            'expected_result' => '200 OK',
        ])->assertRedirect();
        $this->actingAs($admin)->get('/app/tests')->assertOk()->assertSee('Verify checkout token');
        $this->actingAs($admin)->get('/app/usage')->assertOk();
    }

    public function test_authenticated_user_redirected_to_dashboard_from_login_and_sees_dashboard_links(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->get('/login')
            ->assertRedirect(route('app.dashboard'));

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee(route('app.dashboard'));
    }
}
