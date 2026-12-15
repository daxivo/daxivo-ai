<?php

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use BelongsToWorkspace, SoftDeletes;

    protected $fillable = ['workspace_id', 'name', 'slug', 'description'];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }
}
