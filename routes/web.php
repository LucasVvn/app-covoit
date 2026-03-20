<?php

use App\Http\Controllers\ControllerEmployes;
use App\Http\Controllers\ControllerVoitures; // 1. N'oublie pas d'importer le contrôleur
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/employes', [ControllerEmployes::class, 'index'])->name('employes.index');
Route::get('/employes/{id}', [ControllerEmployes::class, 'show'])->name('employes.show');
Route::get('/voitures/{id}', [ControllerVoitures::class, 'show'])->name('voitures.show');