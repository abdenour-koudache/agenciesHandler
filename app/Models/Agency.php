<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    protected $fillable = [
        'name',
        'agency_code',
        'address',
        'city',
        'phone',
        'email',
    ];

    // One Agency → Many Employees
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}

?>