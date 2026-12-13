<?php

use App\Http\Controllers\CatalogueController;
use Illuminate\Support\Facades\Route;

Route::get('/bonjour', function () {
    return 'Bonjour les étudiants 3IIR !';
});

Route::get('/', [CatalogueController::class, 'accueil'])->name('accueil');

Route::get('/produits', [CatalogueController::class, 'produits'])->name('produits');

Route::get('/produits/{id}', [CatalogueController::class, 'detail'])->whereNumber('id')->name('produits.detail');
