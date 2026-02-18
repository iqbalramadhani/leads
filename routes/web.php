<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::post('/leads', [DashboardController::class, 'storeLead'])->name('leads.store');
Route::get('/leads/action/{id}/{action}', [DashboardController::class, 'action'])->name('leads.action');
Route::get('/leads/{id}', [DashboardController::class, 'deleteLead'])->name('leads.delete');
