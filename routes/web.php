<?php

use App\Http\Controllers\HubController;
use Illuminate\Support\Facades\Route;

Route::get('/', HubController::class)->name('hub');
