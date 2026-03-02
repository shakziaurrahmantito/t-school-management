<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class academic extends Model
{
    use HasFactory;

    public function student(){
        return $this->beLongsTo(student::class, "student_id", "student_id");
    } 

    public function classs(){
        return $this->beLongsTo(classs::class, "class_id");
    }

    public function section(){
        return $this->beLongsTo(section::class, "section_id");
    }
}
