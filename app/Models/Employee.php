<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'agency_id',
        'name',
        'email',
        'phone',
        'position',
        'photo_path',
        'rating_avg',
    ];

    // Employee belongs to one Agency
    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
}

?>