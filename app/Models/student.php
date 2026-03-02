<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    use HasFactory;

    public function getBirthAttribute($value){
        return date("Y-m-d", strtotime($value));
    }
}
