<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $table = "divisi";

    protected $fillable = ['name', 'is_active', 'head_user_id', 'description'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function head()
    {
        return $this->belongsTo(User::class, 'head_user_id');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'divisi_id', 'id');
    }
}
