<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BugReportController;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/register', [AuthController::class, 'register'])->name('register');

// Student Feedback Access (Zero-Auth)
Route::get('/', function () { return view('student.enter_code'); })->name('student.entry');
Route::post('/feedback/access', [FeedbackController::class, 'accessFeedback'])->name('feedback.access');
Route::get('/feedback/form/{code}', [FeedbackController::class, 'showForm'])->name('feedback.form');
Route::post('/feedback/submit', [FeedbackController::class, 'submitFeedback'])->name('feedback.submit');

// Bug Report Route
Route::post('/bug-report', [BugReportController::class, 'store'])->name('bug.report');

// Protected Routes Middleware (Simplified for now)
Route::middleware(['web'])->group(function () {
    // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminIndex'])->name('dashboard');
        
        Route::get('/teachers', [AdminController::class, 'teachers'])->name('teachers.index');
        Route::post('/teachers', [AdminController::class, 'storeTeacher'])->name('teachers.store');
        Route::put('/teachers/{id}', [AdminController::class, 'updateTeacher'])->name('teachers.update');
        Route::delete('/teachers/{id}', [AdminController::class, 'destroyTeacher'])->name('teachers.destroy');
        
        Route::get('/courses', [AdminController::class, 'courses'])->name('courses.index');
        Route::post('/courses', [AdminController::class, 'storeCourse'])->name('courses.store');
        Route::put('/courses/{id}', [AdminController::class, 'updateCourse'])->name('courses.update');
        Route::delete('/courses/{id}', [AdminController::class, 'destroyCourse'])->name('courses.destroy');
        
        Route::get('/questions', [AdminController::class, 'questions'])->name('questions.index');
        Route::post('/questions', [AdminController::class, 'storeQuestion'])->name('questions.store');
        Route::put('/questions/{id}', [AdminController::class, 'updateQuestion'])->name('questions.update');
        Route::delete('/questions/{id}', [AdminController::class, 'destroyQuestion'])->name('questions.destroy');
    });

    // Teacher Routes
    Route::prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'teacherIndex'])->name('dashboard');
        Route::get('/feedback/create', [FeedbackController::class, 'create'])->name('feedback.create');
        Route::post('/feedback/store', [FeedbackController::class, 'store'])->name('feedback.store');
        Route::match(['put', 'post'], '/feedback/launch/{id}', [FeedbackController::class, 'launchFeedback'])->name('feedback.launch');
        Route::match(['put', 'post'], '/feedback/update/{id}', [FeedbackController::class, 'update'])->name('feedback.update');
        Route::match(['put', 'post'], '/feedback/stop/{id}', [FeedbackController::class, 'stopFeedback'])->name('feedback.stop');
        Route::get('/feedback/show/{id}', [FeedbackController::class, 'show'])->name('feedback.show');
    });
});
