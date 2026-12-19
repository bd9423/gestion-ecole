<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\ProfController;

/*
Route::get('/', function () {
    return view('welcome');
});
*/
// Route::get('/url', [NomController::class, 'nomMethode'])->name('nom.route');
Route::resource('eleves' , EleveController::class);

Route::get('/eleves/{id}', [EleveController::class, 'show'])->name('show');

Route::controller((EleveController::class))->group(function()
{
    Route::resource('eleve', EleveController::class);
    Route::get('classe/{classe:libelle}/eleve', 'index')->name('eleve.classe');
});


Route::resource('professeur' , ProfController::class);

Route::get('/pdf', [EleveController::class, 'creerPDF'])->name('pdf');

Route::get('/profCreerPDF', [ProfController::class, 'CreerPDF'])->name('profCreerPDF');

Route::get('/classe/{classe:libelle}/pdf', [EleveController::class, 'creerPDF'])->name('pdf.classe');