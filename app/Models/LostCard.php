<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LostCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'batch_id',
        'price', // تغيير من lost_card_price إلى price
        'notes'
    ];

    protected $casts = [
        'price' => 'decimal:2', // تغيير هنا أيضاً
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
    
    // 🆕 Accessor للتوافق
    public function getLostCardPriceAttribute()
    {
        return $this->price;
    }
    
    // 🆕 Mutator للتوافق
    public function setLostCardPriceAttribute($value)
    {
        $this->attributes['price'] = $value;
    }
}