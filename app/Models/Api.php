<?php

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Api extends Model
{
    use BelongsToWorkspace, SoftDeletes;

    protected $fillable = [
        'workspace_id', 'project_id', 'service_id', 'owner_id',
        'name', 'slug', 'category', 'base_url', 'lifecycle_status', 'description', 'is_demo',
    ];

    protected function casts(): array
    {
        return ['is_demo' => 'boolean'];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function endpoints(): HasMany
    {
        return $this->hasMany(Endpoint::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(ApiVersion::class);
    }

    public function specFiles(): HasMany
    {
        return $this->hasMany(SpecFile::class);
    }

    public function authConfigs(): HasMany
    {
        return $this->hasMany(AuthConfig::class);
    }

    public function integrationProjects(): BelongsToMany
    {
        return $this->belongsToMany(IntegrationProject::class, 'api_integration_project');
    }

    public function testCases(): HasMany
    {
        return $this->hasMany(TestCase::class);
    }

    public function releases(): HasMany
    {
        return $this->hasMany(Release::class);
    }

    public function usageRecords(): HasMany
    {
        return $this->hasMany(UsageRecord::class);
    }
}
