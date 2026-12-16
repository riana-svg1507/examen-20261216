<?php
use App\Controllers\AuthController;
use App\Middlewares\AuthMiddleware;

Flight::route('GET /form',  [AuthController::class, 'showAjouter']);

// // Protegees (connexion requise)
// Flight::group('', function () {
//     Flight::route('GET /',                      [EtudiantController::class, 'index']);
//     Flight::route('GET /etudiant/@id:[0-9]+',   [EtudiantController::class, 'show']);
// }, [new AuthMiddleware()]);