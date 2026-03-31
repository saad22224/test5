<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Branch extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'manager_name',
        'phone',
        'password',
        'reservation_fee',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Laravel بيدور على email افتراضياً، لكن انت بتستخدم phone
    public function getAuthIdentifierName()
    {
        return 'phone';
    }

    public function batches()
    {
        return $this->hasMany(Batch::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'branch_id');
    }

    public function activeStudents()
    {
        return $this->hasMany(Student::class, 'branch_id')->where('status', 'نشط');
    }
}