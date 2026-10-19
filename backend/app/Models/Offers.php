<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = [
        'name',
        'product_name',
        'discount',
        'status',
        'start_date',
        'end_date',
        'description',
        'image_url',
    ];
}