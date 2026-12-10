<?php

use App\Http\Controllers\HubController;
use App\Http\Controllers\SystemPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HubController::class, 'index'])->name('hub');

Route::resource('portals-management', SystemPortalController::class)
    ->only(['index', 'store', 'update', 'destroy'])
    ->parameters(['portals-management' => 'portal']);
