<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\TutorController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Student\SessionJoinController;
use App\Http\Controllers\Tutor\TutorSessionController;
use App\Http\Controllers\Tutor\StudentViewController;
use App\Http\Controllers\Student\StudentProfileController;
use App\Http\Controllers\Student\EnrollmentViewController;
use App\Http\Controllers\Tutor\ClassJoinController;
use App\Http\Controllers\Student\JoinClassController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Admin dashboard
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth']);

Route::get('/admin/tutors/create', [TutorController::class, 'create'])->middleware('auth');
Route::post('/admin/tutors', [TutorController::class, 'store'])->middleware('auth');
Route::get('/admin/tutors', [TutorController::class, 'index'])->middleware('auth');
Route::delete('/admin/tutors/{id}', [TutorController::class, 'destroy'])->middleware('auth');
Route::get('/admin/tutors/{id}/photo', [TutorController::class, 'addPhoto'])->middleware('auth');
Route::post('/admin/tutors/{id}/photo', [TutorController::class, 'storePhoto'])->middleware('auth');

Route::get('/admin/sessions/create', [SessionController::class, 'create'])->middleware('auth');
Route::post('/admin/sessions', [SessionController::class, 'store'])->middleware('auth');
Route::get('/admin/sessions', [SessionController::class, 'index'])->middleware('auth');
Route::get('/admin/sessions/{id}/edit', [SessionController::class, 'edit'])->middleware('auth');
Route::post('/admin/sessions/{id}', [SessionController::class, 'update'])->middleware('auth');
Route::delete('/admin/sessions/{id}', [SessionController::class, 'destroy'])->middleware('auth');

Route::get('/admin/students', [StudentController::class, 'index'])->middleware('auth');
Route::delete('/admin/students/{id}', [StudentController::class, 'destroy'])->middleware('auth');

Route::get('/admin/enrollments', [EnrollmentController::class, 'index'])->middleware('auth');
Route::post('/admin/enrollments/{id}/update-payment', [EnrollmentController::class, 'updatePaymentStatus'])->middleware('auth');

Route::post('/admin/payments/{id}/approve-all', [EnrollmentController::class, 'approveAll'])->middleware('auth');

// Tutor dashboard
Route::get('/tutor/dashboard', function () {
    return view('tutor.dashboard');
})->middleware(['auth']);

Route::get('/tutor/profile', [TutorController::class, 'editProfile'])->middleware('auth');
Route::post('/tutor/profile', [TutorController::class, 'updateProfile'])->middleware('auth');

Route::get('/tutor/sessions', [TutorSessionController::class, 'index'])->middleware(['auth']);

Route::get('/tutor/join-class', [ClassJoinController::class, 'index']);


// Student dashboard
Route::get('/student/dashboard', function () {
    return view('student.dashboard');
})->middleware(['auth']);



Route::middleware(['auth'])->group(function () {

    Route::get('/student/sessions', [SessionJoinController::class, 'index'])->middleware('auth');
    Route::post('/student/sessions/{id}/join', [SessionJoinController::class, 'join']);
    Route::post('/student/sessions/{id}/unjoin', [SessionJoinController::class, 'unjoin'])->middleware('auth');
    Route::get('/student/sessions/filter', [SessionJoinController::class, 'filterBySubject'])->middleware('auth');

    Route::get('/tutor/sessions/students', [StudentViewController::class, 'index']);

    Route::get('/student/profile', [StudentProfileController::class, 'edit']);
    Route::post('/student/profile', [StudentProfileController::class, 'update']);

    Route::get('/student/enrollments', [EnrollmentViewController::class, 'index']);

    Route::get('/student/confirm-payment', [SessionJoinController::class, 'confirmPayment'])->middleware('auth');
    Route::get('/student/join-class', [JoinClassController::class, 'index']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    return redirect('/');
});

require __DIR__.'/auth.php';

Route::get('/docs', function () {

    return view('scribe.index');
});
