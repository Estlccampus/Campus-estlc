<?php

use App\Http\Controllers\CompteEtudiant;
use App\Http\Controllers\ComptePersonnel;
use Illuminate\Support\Facades\Route;

//les routes pour l'etudiant

Route::post('/creeretudiants', [CompteEtudiant::class, 'store']);
Route::put('/modifieretudiants', [CompteEtudiant::class, 'update']);
Route::get('/afficheretudiants', [CompteEtudiant::class, 'show']);
Route::get('/listeretudiants', [CompteEtudiant::class, 'index']);
Route::delete('/supprimeretudiants', [CompteEtudiant::class, 'destroy']);

//les routes pour le personnel
Route::post('/creerpersonnels', [ComptePersonnel::class, 'store']);
Route::put('/modifierpersonnels', [ComptePersonnel::class, 'update']);
Route::get('/afficherpersonnels', [ComptePersonnel::class, 'show']);
Route::get('/listerpersonnels', [ComptePersonnel::class, 'index']);
Route::delete('/supprimerpersonnels', [ComptePersonnel::class, 'destroy']);