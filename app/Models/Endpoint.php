<?php

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Endpoint extends Model
{
    use BelongsToWorkspace, SoftDeletes;

    protected $fillable = [
        'workspace_id', 'api_id', 'method', 'path', 'summary',
        'description', 'auth_type', 'request_example', 'response_example', 'is_deprecated',
    ];

    protected function casts(): array
    {
        return ['is_deprecated' => 'boolean'];
    }

    public function api(): BelongsTo
    {
        return $this->belongsTo(Api::class);
    }

    public function parameters(): HasMany
    {
        return $this->hasMany(EndpointParameter::class);
    }
}
