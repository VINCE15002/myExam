<?php

use App\Http\Controllers\SectionController;
use App\Http\Controllers\StudentController;


Route::resource('sections', SectionController::class);
Route::resource('students', StudentController::class);