
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth','role:student'])->group(function(){
    Route::get('/student/exams', function(){
        return view('student.exams');
    });
});
