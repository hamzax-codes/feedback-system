<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedbacks';
    public $timestamps = false;

    protected $fillable = [
        'teacher_id',
        'course_id',
        'feedback_code',
        'status',
        'start_time',
        'end_time',
        'semester',
        'section',
        'questions_data',
    ];

    protected $casts = [
        'questions_data' => 'array',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function responses()
    {
        return $this->hasMany(Response::class);
    }

    public function getAnalyticsAttribute()
    {
        $responses = $this->responses;
        $total = $responses->count();
        if ($total == 0) return ['positive' => 0, 'negative' => 0, 'total' => 0];

        $positiveCount = 0;
        foreach ($responses as $response) {
            $ratings = array_filter($response->answers, fn($v) => is_numeric($v));
            if (empty($ratings)) continue;
            $avg = array_sum($ratings) / count($ratings);
            if ($avg >= 3) $positiveCount++;
        }

        $posPercent = round(($positiveCount / $total) * 100);
        return [
            'positive' => $posPercent,
            'negative' => 100 - $posPercent,
            'total' => $total
        ];
    }
}
