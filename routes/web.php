<?php

use App\Http\Controllers\MangaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MangaController::class,'accueil']);
Route::get('/home',function(){
 return 'Bienvenu sur mangabib';
});
Route::prefix('manga')->group(function(){

Route::get('/create',function(){
 return 'voici ma page de creation';
});
Route::get('/edition',function(){
 return 'voici ma page de d"edition';
});

});
