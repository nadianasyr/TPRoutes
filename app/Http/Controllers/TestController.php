<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
//  5) Ajouter au contrôleur TestController une méthode index qui retourne un message ‘je suis le
// contrôleur TestController’
    public function index()
    {
        return 'je suis le contrôleur TestController';
    }
// 7) Ajouter au contrôleur TestController une autre méthode show qui retourne la vue ‘accueil’
    public function show()
    {
        return view('accueil');
    }
}
