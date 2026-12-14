<?php
Flight::route('GET /',                      [new HomeController(),    'index']);

Flight::route('GET /tournees/nouvelle',     [new TourneeController(), 'form']);
Flight::route('POST /tournees',             [new TourneeController(), 'store']);
Flight::route('GET /liste-jour',            [new TourneeController(), 'listeJour']);      // req. 1
Flight::route('GET /benefice-moto',         [new TourneeController(), 'beneficeMoto']);   // req. 2
Flight::route('GET /benefice-jour',         [new TourneeController(), 'beneficeJour']);   // req. 3
Flight::route('GET /rentables',             [new TourneeController(), 'rentables']);      // req. 4

Flight::route('GET /pannes/nouvelle',       [new PanneController(),   'form']);
Flight::route('POST /pannes',               [new PanneController(),   'store']);
Flight::route('GET /disponibles',           [new PanneController(),   'disponibles']);
Flight::route('GET /taux-pannes',           [new PanneController(),   'taux']);

Flight::route('GET /salaires',              [new SalaireController(), 'jour']);
Flight::route('GET /parametres',            [new SalaireController(), 'parametres']);
Flight::route('POST /parametres/pourcentages',     [new SalaireController(), 'savePourcentages']);
Flight::route('POST /parametres/versement-minimum',[new SalaireController(), 'saveVersementMin']);
