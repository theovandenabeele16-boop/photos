<?php

use App\Http\Controllers\FirstController;
use Illuminate\Support\Facades\Route;


//permet de faire des routes QUE SI connecté
Route::get('/', function () {
    return view('index');
})->name('index');


Route::middleware(['auth'])->group(function () { 
Route::get('/album', [FirstController::class, 'album'])
    ->name('album');


Route::get('/photoadd', [FirstController::class, 'formulairephoto'])
    ->name('photoadd');
Route::post('/photoadd', [FirstController::class, 'photoadd'])
    ->name('photoadd');

Route::get('/albumadd', [FirstController::class, 'formulairealbum'])->name('albumadd');
Route::post('/albumadd', [FirstController::class, 'albumadd'])->name('albumadd');

Route::delete('/photo/{photo}', [FirstController::class, 'photodelete'])->name('photodelete');

Route::get('/recherche', [FirstController::class, 'recherche'])->name('recherche');

}); 