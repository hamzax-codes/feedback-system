<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'course_name',
        'subject_code',
    ];

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }
}
