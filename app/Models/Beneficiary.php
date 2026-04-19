<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Beneficiary extends Model
{
    protected $fillable = ['user_id', 'beneficiary_id', 'nickname'];

public function details()
{
    return $this->belongsTo(User::class, 'beneficiary_id');
}
}
