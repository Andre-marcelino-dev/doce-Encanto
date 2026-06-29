<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    public function employees() { return $this->hasMany(Employee::class); }
    public function activeEmployees() { return $this->hasMany(Employee::class)->where('active', true); }
}
