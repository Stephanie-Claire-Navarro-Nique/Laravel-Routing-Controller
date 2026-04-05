<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/', function(){
//     return "Welcome to Student System";
// });

// Route::get('/', function(){
//     return "List of Students";
// });

// Route::prefix('admin')->group(function() {
//     Route::get('/dashboard', function() {
//         return "Admin Dashboard";
//     });

//     Route::get('/students', function(){
//         return "Admin Student List";
//     });
// });

// Route::get('/student-view', function(){
//     return view('students');
// });

// Route::get('/students-controller', [StudentController::class, 'index']);

// Route::get('/student/{id}', function($id) {
//     return "Student ID: " . $id;
// });

Route::get('/student', function(){
    return view('students');
});

Route::put('/student/update', function() {
    return "Student Updated!";
});
