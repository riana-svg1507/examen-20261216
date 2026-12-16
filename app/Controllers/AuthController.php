<?php
namespace App\Controllers;

use App\Models\UserModel;
use Flight;

class AuthController
{

    public function showAjouter(): void
    {
        Flight::render('form');
    }
}
