<?php

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Release extends Model
{
    use BelongsToWorkspace, SoftDeletes;

    protected $fillable = [
        'workspace_id', 'api_id', 'api_version_id', 'title', 'readiness_checklist',
        'status', 'notes', 'review_comment', 'requested_by', 'reviewed_by', 'reviewed_at', 'release_date',
    ];

    protected function casts(): array
    {
        return [
            'readiness_checklist' => 'array',
            'reviewed_at' => 'datetime',
            'release_date' => 'datetime',
        ];
    }

    public function api(): BelongsTo
    {
        return $this->belongsTo(Api::class);
    }

    public function apiVersion(): BelongsTo
    {
        return $this->belongsTo(ApiVersion::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
