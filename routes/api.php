<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\StudentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/**
 * Get a list of sample sessions.
 * 
 * Returns a list of demo tuition sessions with subject, tutor, day, and time.
 * This endpoint is public and doesn't require authentication.
 * 
 * @group Demo
 * @unauthenticated
 * 
 * @response 200 [
 *   {
 *     "id": 1,
 *     "name": "Mathematics Form 5 Session A",
 *     "subject": "Math",
 *     "tutor": "Sir Danish",
 *     "day": "Monday",
 *     "time": "16:50 - 17:50"
 *   },
 *   {
 *     "id": 2,
 *     "name": "Biology Form 5 Session A",
 *     "subject": "Biology",
 *     "tutor": "Miss Hana",
 *     "day": "Tuesday",
 *     "time": "16:45 - 18:00"
 *   }
 * ]
 */
Route::get('/demo-sessions', function () {
    return response()->json([
        [
            'id' => 1,
            'name' => 'Mathematics Form 5 Session A',
            'subject' => 'Math',
            'tutor' => 'Sir Danish',
            'day' => 'Monday',
            'time' => '16:50 - 17:50',
        ],
        [
            'id' => 2,
            'name' => 'Biology Form 5 Session A',
            'subject' => 'Biology',
            'tutor' => 'Miss Hana',
            'day' => 'Tuesday',
            'time' => '16:45 - 18:00',
        ]
    ]);
});
