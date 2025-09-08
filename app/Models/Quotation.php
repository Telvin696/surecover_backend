<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use HasFactory;

   protected $fillable = [
    'user_id',
    'service_id',
    'amount',
    'premium',


    ];

    public function user()
{
    return $this->belongsTo(\App\Models\User::class);
}

public function service()
{
    return $this->belongsTo(\App\Models\Service::class);
}
}


