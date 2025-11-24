<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExamSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'exam_id',
        'submitted_at',
        'total_score',
        'is_released',
        'released_at',
        'is_fully_graded',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'released_at' => 'datetime',
        'is_released' => 'boolean',
        'is_fully_graded' => 'boolean',
    ];

    protected $appends = ['graded_answers', 'total_answers'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function answers()
    {
        return $this->hasMany(StudentAnswer::class, 'exam_id', 'exam_id')
            ->where('user_id', $this->user_id);
    }

    /**
     * Get the number of graded answers
     */
    public function getGradedAnswersAttribute()
    {
        return StudentAnswer::where('user_id', $this->user_id)
            ->where('exam_id', $this->exam_id)
            ->whereNotNull('marks')
            ->count();
    }

    /**
     * Get the total number of answers
     */
    public function getTotalAnswersAttribute()
    {
        return StudentAnswer::where('user_id', $this->user_id)
            ->where('exam_id', $this->exam_id)
            ->count();
    }
}
