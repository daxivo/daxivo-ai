<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EndpointParameter extends Model
{
    protected $fillable = ['endpoint_id', 'name', 'in', 'type', 'required', 'description', 'example'];

    protected function casts(): array
    {
        return ['required' => 'boolean'];
    }

    public function endpoint(): BelongsTo
    {
        return $this->belongsTo(Endpoint::class);
    }
}
