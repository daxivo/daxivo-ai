<?php

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AuthConfig extends Model
{
    use BelongsToWorkspace, SoftDeletes;

    protected $fillable = [
        'workspace_id', 'api_id', 'name', 'auth_type', 'secret_reference', 'encrypted_value', 'notes',
    ];

    protected $hidden = ['encrypted_value'];

    protected function casts(): array
    {
        return [
            'encrypted_value' => 'encrypted',
        ];
    }

    public function api(): BelongsTo
    {
        return $this->belongsTo(Api::class);
    }

    public function hasEncryptedValue(): bool
    {
        return ! empty($this->attributes['encrypted_value']);
    }

    public function maskedSecret(): string
    {
        if ($this->hasEncryptedValue()) {
            return '•••••••••••• (encrypted)';
        }

        return $this->secret_reference ? 'Ref: ' . $this->secret_reference : 'Not set';
    }
}
