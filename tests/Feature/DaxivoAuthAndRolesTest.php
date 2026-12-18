<?php

namespace Tests\Feature;

use App\Models\Api;
use App\Models\ApiVersion;
use App\Models\Organization;
use App\Models\Release;
use App\Models\Role;
use App\Models\User;
use App\Models\Workspace;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DaxivoAuthAndRolesTest extends TestCase
{
    use RefreshDatabase;

    private Workspace $workspace;
    private Organization $org;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $this->org = Organization::create(['name' => 'Test Org', 'slug' => 'test-org']);
        $this->workspace = Workspace::create([
            'organization_id' => $this->org->id,
            'name' => 'Primary Workspace',
            'slug' => 'primary-ws',
        ]);
    }

    private function makeUser(string $roleSlug, bool $active = true): User
    {
        $role = Role::where('slug', $roleSlug)->firstOrFail();
        $user = User::factory()->create([
            'organization_id' => $this->org->id,
            'role_id' => $role->id,
            'current_workspace_id' => $this->workspace->id,
            'is_active' => $active,
        ]);
        $user->workspaces()->attach($this->workspace->id);

        return $user;
    }

    public function test_guest_is_redirected_from_app_routes(): void
    {
        $this->get('/app/dashboard')->assertRedirect('/login');
        $this->get('/app/apis')->assertRedirect('/login');
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = $this->makeUser('developer', false);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_active_user_can_login_and_logout(): void
    {
        $user = $this->makeUser('developer');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/app/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_user_can_register_new_organization_and_workspace(): void
    {
        $this->get('/register')->assertOk()->assertSee('Create your Daxivo Console account');

        $this->post('/register', [
            'name' => 'New Founder',
            'organization_name' => 'Acme API Systems',
            'email' => 'founder@acme-api.test',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
            'terms' => '1',
        ])->assertRedirect('/app/dashboard');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('organizations', ['name' => 'Acme API Systems']);
        $this->assertDatabaseHas('users', ['email' => 'founder@acme-api.test']);
    }

    public function test_role_permissions_are_enforced_by_policies(): void
    {
        $admin = $this->makeUser('administrator');
        $manager = $this->makeUser('api-manager');
        $developer = $this->makeUser('developer');
        $reviewer = $this->makeUser('reviewer');
        $readonly = $this->makeUser('read-only');

        // Users & Audit logs: Admin only
        $this->actingAs($admin)->get('/app/users')->assertOk();
        $this->actingAs($admin)->get('/app/audit-logs')->assertOk();
        $this->actingAs($manager)->get('/app/users')->assertForbidden();
        $this->actingAs($developer)->get('/app/audit-logs')->assertForbidden();

        // Create API: Admin & API Manager only
        $this->actingAs($manager)->post('/app/apis', [
            'name' => 'Orders API',
            'category' => 'REST',
            'lifecycle_status' => 'active',
        ])->assertRedirect();

        $this->actingAs($developer)->post('/app/apis', [
            'name' => 'Blocked API',
            'category' => 'REST',
            'lifecycle_status' => 'active',
        ])->assertForbidden();

        $api = Api::firstOrFail();

        // Create Endpoint: Developer allowed, Reviewer & Read-only forbidden
        $this->actingAs($developer)->post('/app/endpoints', [
            'api_id' => $api->id,
            'method' => 'GET',
            'path' => '/orders',
            'summary' => 'List orders',
            'auth_type' => 'bearer',
        ])->assertRedirect();

        $this->actingAs($reviewer)->post('/app/endpoints', [
            'api_id' => $api->id,
            'method' => 'GET',
            'path' => '/blocked',
            'summary' => 'Blocked',
            'auth_type' => 'bearer',
        ])->assertForbidden();

        $this->actingAs($readonly)->post('/app/endpoints', [
            'api_id' => $api->id,
            'method' => 'GET',
            'path' => '/blocked2',
            'summary' => 'Blocked',
            'auth_type' => 'bearer',
        ])->assertForbidden();

        // Release Approval: Reviewer & API Manager & Admin allowed, Developer & Read-only forbidden
        $version = ApiVersion::create([
            'workspace_id' => $this->workspace->id,
            'api_id' => $api->id,
            'version_number' => '1.0.0',
            'status' => 'draft',
        ]);
        $release = Release::create([
            'workspace_id' => $this->workspace->id,
            'api_id' => $api->id,
            'api_version_id' => $version->id,
            'title' => 'Orders v1.0.0',
            'status' => 'pending_review',
        ]);

        $this->actingAs($developer)->post("/app/releases/{$release->id}/approve")->assertForbidden();
        $this->actingAs($readonly)->post("/app/releases/{$release->id}/approve")->assertForbidden();
        $this->actingAs($reviewer)->post("/app/releases/{$release->id}/approve", [
            'review_comment' => 'Verified.',
        ])->assertRedirect();

        $this->assertEquals('approved', $release->fresh()->status);

        // Read-only can view dashboard and APIs
        $this->actingAs($readonly)->get('/app/dashboard')->assertOk();
        $this->actingAs($readonly)->get('/app/apis')->assertOk();
    }
}
