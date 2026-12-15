<?php

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class IntegrationProject extends Model
{
    use BelongsToWorkspace, SoftDeletes;

    protected $fillable = [
        'workspace_id', 'name', 'objective', 'priority', 'status', 'target_date', 'owner_id', 'is_demo',
    ];

    protected function casts(): array
    {
        return [
            'target_date' => 'date',
            'is_demo' => 'boolean',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function apis(): BelongsToMany
    {
        return $this->belongsToMany(Api::class, 'api_integration_project');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'integration_project_user');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(IntegrationTask::class);
    }
}
