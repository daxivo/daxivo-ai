<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'work_email', 'company', 'team_size',
        'message', 'consent_given', 'status', 'source', 'ip_address', 'notes',
    ];

    protected function casts(): array
    {
        return ['consent_given' => 'boolean'];
    }
}
