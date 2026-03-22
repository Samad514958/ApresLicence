<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\EmprunterController;

// Page d'accueil → redirige vers la liste des livres
Route::get('/', function () {
    return redirect()->route('livres.index'); 
    // return view('welcome'); // ancien accueil, mis en commentaire
})->name('home');

// Dashboard sécurisé
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Importer des routes supplémentaires
require __DIR__.'/settings.php';

// CRUD complet pour la bibliothèque
Route::resource('livres', LivreController::class);
Route::resource('categories', CategoryController::class);
Route::resource('students', StudentController::class);
Route::resource('emprunts', EmpruntController::class);
Route::resource('emprunters', EmprunterController::class);

// Ancienne route test avec tableau statique
// ⚠️ Cette route peut entrer en conflit avec Route::resource('students', ...)
/*
Route::get('/students', function () {
    $students = [
        ["nom" => "Samad", "prenom" => "DJIMAH", "age" => 22],
        ["nom" => "Kossi", "prenom" => "Mensah", "age" => 24],
        ["nom" => "Afi", "prenom" => "Togbe", "age" => 21],
        ["nom" => "Yaw", "prenom" => "Komi", "age" => 23],
        ["nom" => "Akou", "prenom" => "Sika", "age" => 20],
        ["nom" => "Kodjo", "prenom" => "Agbo", "age" => 25],
        ["nom" => "Ama", "prenom" => "Koffi", "age" => 22],
        ["nom" => "Eyram", "prenom" => "Dzifa", "age" => 19],
        ["nom" => "Sena", "prenom" => "Boko", "age" => 23],
        ["nom" => "Edem", "prenom" => "Kossi", "age" => 24],
    ];

    return view('students', compact('students'));
});
*/