<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'organization_id',
        'role_id',
        'current_workspace_id',
        'name',
        'email',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function currentWorkspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class, 'current_workspace_id');
    }

    public function workspaces(): BelongsToMany
    {
        return $this->belongsToMany(Workspace::class, 'workspace_user');
    }

    public function activeWorkspace(): ?Workspace
    {
        if ($this->current_workspace_id && $this->workspaces()->where('workspaces.id', $this->current_workspace_id)->exists()) {
            return $this->currentWorkspace;
        }

        $first = $this->workspaces()->first();
        if ($first) {
            $this->forceFill(['current_workspace_id' => $first->id])->saveQuietly();
        }

        return $first;
    }

    public function hasRole(string ...$slugs): bool
    {
        return $this->role && in_array($this->role->slug, $slugs, true);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('administrator');
    }

    public function canManageApis(): bool
    {
        return $this->hasRole('administrator', 'api-manager');
    }

    public function canEditTechnicalRecords(): bool
    {
        return $this->hasRole('administrator', 'api-manager', 'developer');
    }

    public function canApproveReleases(): bool
    {
        return $this->hasRole('administrator', 'api-manager', 'reviewer');
    }
}
