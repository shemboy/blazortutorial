<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TutorialController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// Auth Routes (Login & Registration)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['userauth'])->group(function() {
    Route::get('/', [TutorialController::class, 'index'])->name('home');
    Route::get('/tutorial/{slug}', [TutorialController::class, 'chapter'])->name('chapter');
    Route::get('/quizzes', [TutorialController::class, 'quizzes'])->name('quizzes');
    Route::get('/quiz/{id}', [TutorialController::class, 'quiz'])->name('quiz');
    Route::get('/quiz-results', [TutorialController::class, 'quizResults'])->name('quiz.results');
    Route::get('/quiz-hourly/{id}', [TutorialController::class, 'hourlyQuiz'])->name('quiz.hourly');
    Route::get('/check-hourly-quiz', [TutorialController::class, 'checkHourlyQuiz'])->name('quiz.check_hourly');
    Route::post('/quiz/submit', [TutorialController::class, 'submitAnswer'])->name('quiz.submit');
    Route::post('/log-activity', [AuthController::class, 'logActivity'])->name('log_activity');
    
    Route::get('/exercises', [TutorialController::class, 'exercises'])->name('exercises');
    Route::get('/exercise/{id}', [TutorialController::class, 'exercise'])->name('exercise');

    // Admin Routes
    Route::middleware(['admin'])->prefix('admin')->group(function() {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/database', [AdminController::class, 'databaseViewer'])->name('admin.database');
        Route::get('/quizzes', [AdminController::class, 'quizzes'])->name('admin.quizzes');
        Route::get('/answer-key', [AdminController::class, 'answerKey'])->name('admin.answer_key');
        Route::get('/scores', [AdminController::class, 'userScores'])->name('admin.user_scores');
        
        Route::delete('/database/{table}/{id}', [AdminController::class, 'deleteData'])->name('admin.database.delete');
        
        // Admin User Creation
        Route::post('/users', [AdminController::class, 'createUser'])->name('admin.users.store');
        Route::post('/users/{id}/section', [AdminController::class, 'updateUserSection'])->name('admin.users.update_section');
        
        // Admin Settings
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
        Route::post('/trigger-hourly-quiz', [AdminController::class, 'triggerHourlyQuiz'])->name('admin.hourly_quiz.trigger');

        Route::post('/chapters', [AdminController::class, 'storeChapter'])->name('admin.chapters.store');        Route::post('/quizzes/{id}', [AdminController::class, 'updateQuiz'])->name('admin.quizzes.update');
        Route::post('/quizzes-toggle-random', [AdminController::class, 'toggleAllRandomization'])->name('admin.quizzes.toggle_random');
        
        Route::get('/activity-log', [AdminController::class, 'activityLog'])->name('admin.activity_log');
    });
});
