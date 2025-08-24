<?php

use App\Http\Controllers\MetronicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MetronicController::class, 'index'])->name('metronic.index');
