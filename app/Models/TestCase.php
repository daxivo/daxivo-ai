<?php

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TestCase extends Model
{
    use BelongsToWorkspace, SoftDeletes;

    protected $fillable = [
        'workspace_id', 'api_id', 'endpoint_id', 'integration_project_id',
        'title', 'preconditions', 'steps', 'expected_result', 'created_by',
    ];

    public function api(): BelongsTo
    {
        return $this->belongsTo(Api::class);
    }

    public function endpoint(): BelongsTo
    {
        return $this->belongsTo(Endpoint::class);
    }

    public function integrationProject(): BelongsTo
    {
        return $this->belongsTo(IntegrationProject::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(TestResult::class);
    }
}
