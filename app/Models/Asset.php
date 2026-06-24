<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = ['name', 'serial_number', 'type', 'status'];

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
}