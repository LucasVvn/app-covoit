<?php

use App\Http\Controllers\ControllerEmployes;
use App\Http\Controllers\ControllerVoitures;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('employes', ControllerEmployes::class);
Route::resource('voitures', ControllerVoitures::class);

Route::get('/employes/{employe}', [ControllerEmployes::class, 'show'])
    ->middleware(['hasVoiture', 'hasCampus'])
    ->name('employes.show');

Route::get('/voitures/{voiture}', [ControllerVoitures::class, 'show'])
    ->middleware('isNotBus')
    ->name('voitures.show');