<?php

use App\Http\Controllers\ProduitController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientPotentielleController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\EnvoiNewsletterController;

Route::post('/envoyer-newsletter', [EnvoiNewsletterController::class, 'envoyer']);
Route::apiResource('produits', ProduitController::class);
Route::apiResource('clients-potentiels', ClientPotentielleController::class);
Route::post('/generate-newsletter', [NewsletterController::class, 'generate'])->name('generate-newsletter');
Route::get('/preview-newsletter/{id}', function ($id) {
    return App\Models\Newsletter::findOrFail($id)->newsletter_html;
});
Route::post('/produits/{id}/images', [ProduitController::class, 'uploadImage']);
Route::delete('/produits/{id}/images/{imageId}', [ProduitController::class, 'deleteImage']);
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
