<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use DB;

class sectionValidation implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */

    public $talbe;
    public $column;
    public $class_id;
    public $excludeID;

    public function __construct($table, $column, $class_id, $excludeID = null){
        $this->table        = $table;
        $this->column       = $column;
        $this->class_id     = $class_id;
        $this->excludeID    = $excludeID;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {

        $query = DB::table($this->table)
            ->where($this->column, $value)
            ->where("class_id", $this->class_id);

        if($this->excludeID){
            $query->where("id", "!=", $this->excludeID);
        }

        if($query->exists()){
            $fail("The $value has already taken.");
        }

    }

}
