<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class section extends Model
{
    use HasFactory;

    public function classs(){
        return $this->beLongsTo(classs::class, "class_id");
    }
}
