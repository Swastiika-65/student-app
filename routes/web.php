<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LoginController;
use App\Http\Middleware\VerifyAge;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CounselorController;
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



Route::get('/', [App\Http\Controllers\StudentController::class,'create'])->name('student.create');
Route::post('/store', [App\Http\Controllers\StudentController::class,'store'])->name('student.store');
Route::get('/show', [App\Http\Controllers\StudentController::class,'index'])->name('student.index');
Route::get('/show/{id}', [App\Http\Controllers\StudentController::class,'show'])->name('student.show');
Route::get('/edit/{student}', [App\Http\Controllers\StudentController::class,'edit'])->name('student.edit');
Route::put('/update/{student}', [App\Http\Controllers\StudentController::class,'update'])->name('student.update');
Route::delete('student/destroy/{id}', [App\Http\Controllers\StudentController::class,'destroy'])->name('student.destroy');
// Route::post('/student/add', [StudentController::class, 'Add']) ->name('student.Add');
// Route::post('/counselors_import_csv', [CounselorController::class, 'importFromCsv'])
//      ->name('counselors.import.csv');
// Route::post('/csv-upload', [CounselorController::class, 'upload'])
//     ->name('csv.upload');



// Route::resource('/', App\Http\Controllers\StudentController::class);


Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLogin'])->name('login');
Route::post('/login-process', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.process');

Route::get('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
// Route::get('/student/create', [StudentController::class, 'create'])->name('student.create');

// Only logged-in user can see dashboard
// Route::get('/dashboard', function () {
//   return redirect()->route('student.index');
// })->middleware('auth')->name('dashboard');
// Route::get('/create', [StudentController::class, 'VerifyAge'])
//      ->middleware('VerifyAge');
// Route::post('/test-age', function () {
//     return 'Middleware Passed. You are allowed.';
// })->middleware('verify.age');
// Show the form
// Route::get('/check-age', function () {
//     return view('test-middleware');   // your blade file
// });

// // Route protected by middleware
// Route::post('/test-age', function () {
//     return 'You are allowed to visit 🎉';
// })->middleware('verify.age');
Route::get('/test-age', [StudentController::class, 'accounts'])
      ->middleware('auth', 'verify.age')
      ->name('test.age');



