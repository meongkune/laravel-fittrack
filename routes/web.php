<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\WorkoutController;
use App\Http\Controllers\DietController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

use App\Models\WorkoutLog;
use App\Models\DietLog;
use Carbon\Carbon;


use App\Http\Controllers\AdminController;

Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
Route::get('/admin/exercises', [AdminController::class, 'exercises'])->name('admin.exercises');
Route::post('/admin/exercises', [AdminController::class, 'exercisesStore'])->name('admin.exercises.store');
Route::delete('/admin/exercises/{id}', [AdminController::class, 'exercisesDelete'])->name('admin.exercises.delete');



/* 로그인 */
Route::get('/login', [LoginController::class, 'form'])->name('login.form');
Route::post('/login/check', [LoginController::class, 'check'])->name('login.check');

/* 로그아웃 */
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

/* 회원가입 */
Route::get('/register', [RegisterController::class, 'form'])->name('register.form');
Route::post('/register/store', [RegisterController::class, 'store'])->name('register.store');

Route::get('/workouts', [WorkoutController::class, 'index'])->name('workouts.index');
Route::post('/workouts', [WorkoutController::class, 'store'])->name('workouts.store');
// workouts
Route::delete('/workouts/{id}', [WorkoutController::class, 'destroy']);
Route::put('/workouts/{id}', [WorkoutController::class, 'update']);

Route::get('/stats', [StatsController::class, 'index'])->name('stats.index');
Route::get('/stats/data', [StatsController::class, 'data'])->name('stats.data'); // (주간/월간/연간 탭용 JSON)

Route::get('/diets', [DietController::class, 'index']);          // 목록
Route::post('/diets', [DietController::class, 'store']);         // 추가
Route::put('/diets/{id}', [DietController::class, 'update']);    // 수정
Route::delete('/diets/{id}', [DietController::class, 'destroy']); // 삭제

Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');


/* 첫 접속은 로그인으로 */
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


Route::get('/meals', [DietController::class, 'index'])->name('meals.index');
Route::post('/meals', [DietController::class, 'store'])->name('meals.store');

Route::get('/stats', fn() => view('stats.index'))->name('stats.index');

// Route::get('/', function () {
//     return view('welcome');
// });
