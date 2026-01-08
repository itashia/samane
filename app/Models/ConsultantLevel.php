<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ConsultantLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'min_score',
        'max_score',
        'order',
        'is_active'
    ];

    public function consultants(): HasMany
    {
        return $this->hasMany(Consultant::class, 'level_id');
    }
}
