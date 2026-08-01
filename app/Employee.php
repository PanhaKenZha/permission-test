<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table ="employees";
    protected $fillable = [
        'head_employee_id','name','role','email','password'
    ];
}
