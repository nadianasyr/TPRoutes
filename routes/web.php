<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;


// 1) Ajouter une route qui permet de retourner le message ‘Bonjour Laravel’ ?
Route::get('/home', function () {
    return 'Bonjour Laravel';
});


// 3) Ajouter une route qui permet de router la vue ‘accueil’ ?
// Route::get('/accueil', function () {
//      return view('accueil');
//  });


// ROUTES NOMMEES : 1) Nommer la route qui permet de router la vue ‘accueil’’ avec le nom accueil?
Route::get('/accueil', function () {
    return view('accueil');
})->name('accueil');

// 6) Ajouter une route qui permet de router la méthode index du Contrôleur TestController ?
Route::get('/test', [TestController::class, 'index']);

// 8) Ajouter une route qui permet de router la méthode show du Contrôleur TestController ?
Route::get('/test', [TestController::class, 'show']);

// 10) Ajouter une route qui permet de router la vue ‘accueil’’ en utilisant le view route ?
Route::view('/view', 'accueil');


// Paramettre de Route : 1) Ajouter une route qui permet de retourner le message ‘Bonjour Yahya’ ?
// Route::get('/home/{nom}', function ($nom) {
//        return 'Bonjour ' . $nom;
//});

// 2) Modifier la route pour retourner le message ‘Bonjour Ritaje votre Age est 7 ans’ ?
// Route::get('/home/{nom}/{age}', function ($nom, $age) {
//    return "Bonjour $nom votre Age est $age ans";
//});

// 3) Modifier la route pour retourner le message ‘Bonjour Ritaje votre Age est 7 ans’ pour les
// deux cas suivants ?
Route::get('/home/{nom}/{age?}', function ($nom, $age = 7) {
    return "Bonjour $nom votre Age est $age ans";
});