<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    //
    protected $table = 'class';
    public $timestamps = false;

    protected $fillable = [
        // 'user_id',
        'name',
        'major',
    ];

    public function Student_class()
    {
        return $this->belongsTo(Student_class::class);
    }

    public function students()
    {
        return $this->belongsToMany(\App\Student::class, 'student_class', 'class_id', 'student_id');
    }
}
