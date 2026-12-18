<?php

require_once 'inc/page.inc.php';

$page = new HTMLPage('Le jeu des allumettes');

// À vous de jouer : le jeu se construit ici.

$html =<<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Le jeu des allumettes</h1>    
    </div>
    <div>
        <div>
            <p>PHP :</p>
        </div>
        <div>
            <p>VS</p>
        </div>
        <div>
            <p>Joueur :</p>
        </div>
    </div>
    <div>
        <input type="text" name="Nombre de allumettes restante" id="allumettes" value="$nbr_allumette">
    </div>
    <div>
        <label for="button">A vous de jouer !</label>
        <div>
            <button>tirer 1 allumettes</button>
        </div>
        <div>
            <button>tirer 2 allumettes</button>
        </div>
        <div>
            <button>tirer 3 allumettes</button>
        </div>
        
    </div>
</body>
</html>
HTML;

echo $html;
echo $page->render();
