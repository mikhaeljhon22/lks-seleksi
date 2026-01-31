<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class installments extends Model
{
    protected $table = 'installments';

    protected $fillable = [
        'id',
        'brand_id',
        'cars',
        'description',
        'price'
    ];
}
