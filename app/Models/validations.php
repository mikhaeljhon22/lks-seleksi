<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class validations extends Model
{
    protected $table = 'validations';

    protected $fillable = [
        'society_id',
        'validator_id',
        'job',
        'job_description',
        'income',
        'reason_accepted',
        'validator_notes',
        'validator_name'
    ];
}
