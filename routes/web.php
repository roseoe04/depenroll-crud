<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SchoolDataController;
use App\Http\Controllers\SchoolLevelController;

Route::get('/', fn() => redirect()->route('schooldatas.index'));

Route::resource('schooldatas', SchoolDataController::class);
Route::resource('schoollevels', SchoolLevelController::class);
