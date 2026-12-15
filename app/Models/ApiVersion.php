<?php

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApiVersion extends Model
{
    use BelongsToWorkspace, SoftDeletes;

    protected $fillable = [
        'workspace_id', 'api_id', 'version_number', 'status',
        'release_notes', 'compatibility_notes', 'released_at', 'deprecated_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'released_at' => 'datetime',
            'deprecated_at' => 'datetime',
        ];
    }

    public function api(): BelongsTo
    {
        return $this->belongsTo(Api::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function releases(): HasMany
    {
        return $this->hasMany(Release::class);
    }
}
