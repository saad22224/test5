<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Batch extends Model
{
    protected $fillable = [
        'branch_id',
        'name',
        'status',
        'annual_price',
        'reservation_fee',
        'periodic_amount',
        'period_months',
        'requirements_price',
        'certificate_price',
        'lost_card_price',
        'exam_retake_price'
    ];

    protected $casts = [
        'annual_price' => 'decimal:2',
        'reservation_fee' => 'decimal:2',
        'periodic_amount' => 'decimal:2',
        'requirements_price' => 'decimal:2',
        'certificate_price' => 'decimal:2',
        'lost_card_price' => 'decimal:2',
        'exam_retake_price' => 'decimal:2',
        'period_months' => 'integer'
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    // العلاقة الجديدة
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
}