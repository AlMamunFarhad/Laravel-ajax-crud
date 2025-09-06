<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeveloperTest\CityController;
use App\Http\Controllers\DeveloperTest\StateController;
use App\Http\Controllers\DeveloperTest\CountryController;
use Illuminate\Support\Facades\File;

Route::get('/change-url/{page?}', function ($page = null) {
    $page = $page ?? 'index.html';

    $path = public_path("html/{$page}");

    if (File::exists($path)) {
        return response()->file($path);
    }
    abort(404);
});

// Countries
Route::get('/', fn() => view('countries.index')); // Countries page
Route::resource('countries', CountryController::class)->except(['create','show','edit']); 

// States
Route::get('/states-page', fn() => view('states.index'))->name('states.page'); // States page
Route::resource('states', StateController::class)->except(['create','show','edit']); 

// Cities
Route::get('/cities-page', fn() => view('cities.index'))->name('cities.page'); // Cities page
Route::resource('cities', CityController::class)->except(['create','show','edit']); 



