<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BranchMessage extends Model
{
    protected $fillable = ['branch_id', 'title', 'message', 'expiry'];
}
