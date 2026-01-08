<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Consultant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'level_id',
        'slug',
        'national_code',
        'bank_account_number',
        'experience_year',
        'cooperation_year',
        'admission_field',
        'personal_field',
        'admission_year',
        'national_rank',
        'regional_rank',
        'university',
        'sample_plans',
        'consultation_skills',
        'personality_traits',
        'capacity',
        'bio',
        'ai_analysis',
        'about',
        'profile_status',
        'rejection_reason',
        'is_active'
    ];

    protected $casts = [
        'sample_plans' => 'array',
        'consultation_skills' => 'array',
        'personality_traits' => 'array',
        'experience_year' => 'integer',
        'cooperation_year' => 'integer',
        'admission_year' => 'integer',
        'capacity' => 'integer',
        'is_active' => 'boolean'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(ConsultantLevel::class);
    }
}
