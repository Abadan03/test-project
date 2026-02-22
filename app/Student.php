<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    //
    protected $table = 'student';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'email',
        'age',
        'phone_number',
        'picture',
    ];

    public function Student_class()
    {
        return $this->belongsTo(Student_class::class);
    }

    public function classes()
    {
        return $this->belongsToMany(
            \App\Classes::class,
            'student_class',
            'student_id',
            'class_id'
        )->withPivot('major');
    }

}
