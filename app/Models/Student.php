<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'batch_id', 'phone', 'parent_phone', 'subscription_date',
        'national_id', 'total_amount', 'paid_amount', 'deposit_amount',
        'deposit_paid_status', 'requirements_amount', 'requirements_total_amount',
        'certificate_taken', 'image', 'status', 'certificate_amount',
        'requirements_price', 'certificate_price', 'lost_card_price', 'exam_retake_price',
        'branch_id'
    ];

    protected $casts = [
        'subscription_date' => 'date',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
        'requirements_amount' => 'decimal:2',
        'requirements_total_amount' => 'decimal:2',
        'certificate_amount' => 'decimal:2',
        'requirements_price' => 'decimal:2',
        'certificate_price' => 'decimal:2',
        'lost_card_price' => 'decimal:2',
        'exam_retake_price' => 'decimal:2',
    ];

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_student')
            ->withPivot('created_at')
            ->withTimestamps();
    }

    // 🆕 إضافة العلاقة مع بدل فاقد الكرنيه
    public function lostCards()
    {
        return $this->hasMany(LostCard::class);
    }

    // 🆕 دالة لحساب إجمالي تكلفة بدل فاقد الكرنيه
    public function getTotalLostCardCostAttribute()
    {
        return $this->lostCards->sum('price'); 
    }

    // 🆕 دالة للحصول على عدد مرات البدل الفاقد
    public function getLostCardCountAttribute()
    {
        return $this->lostCards()->count();
    }

    // 🆕 دالة لحساب السعر النهائي مع كل الإضافات
    public function getFinalTotalAttribute()
    {
        $reservationFee = $this->batch ? $this->batch->reservation_fee : 0;
        $coursesTotal = $this->courses->sum('price');
        $lostCardsTotal = $this->total_lost_card_cost;
        $examRetakesTotal = $this->total_exam_retake_cost;
        $certificateTotal = (float) ($this->certificate_amount ?? 0);
        
        return $this->total_amount + $reservationFee + $coursesTotal + $lostCardsTotal + $examRetakesTotal + $certificateTotal;
    }

    // 🆕 إضافة العلاقة مع إعادة الامتحان
    public function examRetakes()
    {
        return $this->hasMany(ExamRetake::class);
    }

    // 🆕 دالة لحساب إجمالي تكلفة إعادة الامتحان
    public function getTotalExamRetakeCostAttribute()
    {
        return $this->examRetakes->sum('price');
    }

    // 🆕 دالة للحصول على عدد مرات إعادة الامتحان
    public function getExamRetakeCountAttribute()
    {
        return $this->examRetakes()->count();
    }
}