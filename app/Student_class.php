<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Student_class extends Model
{
    //

    protected $table = 'student_class';
    public $timestamps = false;

    // protected $fillable = [
    //     'student_id',
    //     'class_id',
    //     'major',
    // ];

    // public function Student()
    // {
    //     return $this->hasMany(Student::class);
    // }

    // public function Classes()
    // {
    //     return $this->hasMany(Classes::class);
    // }
}
