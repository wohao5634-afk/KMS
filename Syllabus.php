<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Syllabus extends Model
{
    protected $table = 'syllabuses';

    protected $fillable = [
        'course_code',
        'course_title',
        'course_credit',
        'semester',
        'academic_year',
        'instructor',
        'department',
        'college',
        'campus',
        'status',
        'comment',            // legacy dean comment field
        'evaluator_comment',  // NEW
        'dean_comment',       // NEW
        'user_id',
        'file_path',
    ];
}
