<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    $artists = \App\Models\Artist::all();
    foreach ($artists as $artist) {
        if (Storage::disk('public')->exists("artists-data/{$artist->slug}.jpg")) {
            $artist
                ->addMediaFromDisk("artists-data/{$artist->slug}.jpg", 'public')
                ->toMediaCollection('image');
        }
    }
    return view('welcome');
});
