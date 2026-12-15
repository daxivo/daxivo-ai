<?php

namespace Tests\Feature;

use App\Models\Api;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use App\Models\Workspace;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DaxivoWorkspaceIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_access_api_in_another_workspace(): void
    {
        $this->seed(RoleSeeder::class);

        $org = Organization::create(['name' => 'Org', 'slug' => 'org']);
        $wsA = Workspace::create(['organization_id' => $org->id, 'name' => 'Workspace A', 'slug' => 'ws-a']);
        $wsB = Workspace::create(['organization_id' => $org->id, 'name' => 'Workspace B', 'slug' => 'ws-b']);

        $adminRole = Role::where('slug', 'administrator')->firstOrFail();

        $userA = User::factory()->create([
            'organization_id' => $org->id,
            'role_id' => $adminRole->id,
            'current_workspace_id' => $wsA->id,
            'is_active' => true,
        ]);
        $userA->workspaces()->attach($wsA->id);

        $apiB = Api::create([
            'workspace_id' => $wsB->id,
            'name' => 'Secret Workspace B API',
            'slug' => 'secret-ws-b-api',
            'category' => 'REST',
            'lifecycle_status' => 'active',
        ]);

        $this->actingAs($userA)->get('/app/apis')
            ->assertOk()
            ->assertDontSee('Secret Workspace B API');

        $this->actingAs($userA)->get("/app/apis/{$apiB->id}")->assertForbidden();
        $this->actingAs($userA)->delete("/app/apis/{$apiB->id}")->assertForbidden();
    }
}
