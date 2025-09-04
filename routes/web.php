<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\MedicamentController;
use App\Models\Client;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Models\Medicament;


Route::get('/client', [ClientController::class, 'create'])->name('client.create');
Route::post('/client/store', [ClientController::class, 'store'])->name('client.store');

Route::get('/clientEdit', [ClientController::class, 'edit'])->name('client.edit');
Route::delete('/client/{id}', [ClientController::class, 'destroy'])->name('client.destroy');
Route::put('/client/{id}', [ClientController::class, 'update'])->name('client.update');

Route::get('/user/{id}/edit', [UserController ::class, 'edit'])->name('user.edit');
Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');
Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');

Route::get('/admin/clients', [AdminController::class, 'index'])->name('admin.clients');

Route::get('/liste', [ClientController::class, 'index'])->name('liste');
Route::resource('client', ClientController::class)->only(['index', 'edit', 'update', 'destroy']);
Route::resource('client', ClientController::class)->only(['index', 'edit', 'update', 'destroy']);

Route::get('/', [MedicamentController::class, 'index']);
Route::post('/med', [MedicamentController::class, 'store'])->name('medicaments.store');
Route::delete('/med/{id}', [MedicamentController::class, 'destroy'])->name('medicaments.destroy');


 