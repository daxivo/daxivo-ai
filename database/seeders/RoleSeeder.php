<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Administrator', 'slug' => 'administrator', 'description' => 'Full access to users, settings, audit logs, APIs, and releases.'],
            ['name' => 'API Manager', 'slug' => 'api-manager', 'description' => 'Manage APIs, endpoints, versions, integrations, tests, and release approvals.'],
            ['name' => 'Developer', 'slug' => 'developer', 'description' => 'Document endpoints, versions, tasks, and test results.'],
            ['name' => 'Reviewer', 'slug' => 'reviewer', 'description' => 'Review and approve or reject releases.'],
            ['name' => 'Read-only', 'slug' => 'read-only', 'description' => 'View workspace records without modifying data.'],
        ];

        foreach ($roles as $data) {
            Role::updateOrCreate(['slug' => $data['slug']], $data);
        }

        $permissions = [
            ['name' => 'Manage Users & Settings', 'slug' => 'manage-users-settings'],
            ['name' => 'View Audit Log', 'slug' => 'view-audit-log'],
            ['name' => 'Manage APIs', 'slug' => 'manage-apis'],
            ['name' => 'Edit Technical Records', 'slug' => 'edit-technical-records'],
            ['name' => 'Approve Releases', 'slug' => 'approve-releases'],
            ['name' => 'View Workspace Records', 'slug' => 'view-workspace'],
        ];

        foreach ($permissions as $perm) {
            Permission::updateOrCreate(['slug' => $perm['slug']], $perm);
        }

        $rolePermissions = [
            'administrator' => ['manage-users-settings', 'view-audit-log', 'manage-apis', 'edit-technical-records', 'approve-releases', 'view-workspace'],
            'api-manager' => ['manage-apis', 'edit-technical-records', 'approve-releases', 'view-workspace'],
            'developer' => ['edit-technical-records', 'view-workspace'],
            'reviewer' => ['approve-releases', 'view-workspace'],
            'read-only' => ['view-workspace'],
        ];

        foreach ($rolePermissions as $roleSlug => $permSlugs) {
            $role = Role::where('slug', $roleSlug)->first();
            $permIds = Permission::whereIn('slug', $permSlugs)->pluck('id');
            $role->permissions()->sync($permIds);
        }
    }
}
