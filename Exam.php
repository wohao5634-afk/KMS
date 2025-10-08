<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $table = 'exams';
    protected $primaryKey = 'exam_id';

    protected $fillable = [
        'user_id', 'course_code', 'course_title', 'exam_type',
        'semester', 'academic_year', 'campus', 'department',
        'college', 'instructor', 'file_path', 'status',
        'evaluator_comment', 'dean_comment'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
