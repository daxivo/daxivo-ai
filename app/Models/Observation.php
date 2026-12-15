<?php

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Observation extends Model
{
    use BelongsToWorkspace, SoftDeletes;

    protected $fillable = [
        'workspace_id', 'api_id', 'environment_id', 'title', 'body', 'category', 'observed_at', 'created_by',
    ];

    protected function casts(): array
    {
        return ['observed_at' => 'datetime'];
    }

    public function api(): BelongsTo
    {
        return $this->belongsTo(Api::class);
    }
}
