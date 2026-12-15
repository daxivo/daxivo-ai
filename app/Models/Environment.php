<?php

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Environment extends Model
{
    use BelongsToWorkspace, SoftDeletes;

    protected $fillable = ['workspace_id', 'name', 'slug', 'base_url_template', 'description', 'is_production'];

    protected function casts(): array
    {
        return [
            'is_production' => 'boolean',
        ];
    }
}
