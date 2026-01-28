<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BugReport extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'role',
        'module_name',
        'feedback_code',
        'description',
        'screenshot_path',
        'status',
    ];
}
