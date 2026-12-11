<?php
// Mini API JSON : php -S localhost:8000 api.php puis http://localhost:8000

$chemin = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// La page web (index.html) est servie telle quelle par le serveur PHP.
if ($chemin === '' || is_file(__DIR__ . '/' . $chemin)) {
    return false;
}

$capteurs = [
    ['id' => 1, 'nom' => 'Température salle S206', 'valeur' => 21.5, 'unite' => '°C', 'actif' => true],
    ['id' => 2, 'nom' => 'Humidité salle S206', 'valeur' => 48, 'unite' => '%', 'actif' => true],
    ['id' => 3, 'nom' => 'CO2 salle S206', 'valeur' => 820, 'unite' => 'ppm', 'actif' => false],
    ['id' => 4, 'nom' => 'Luminosité salle S206', 'valeur' => 350, 'unite' => 'lx', 'actif' => true],
];

// On lit la méthode HTTP pour refuser toute opération autre qu'une lecture GET.
$methode = $_SERVER['REQUEST_METHOD'];

// Cette fonction envoie une réponse JSON avec son code HTTP, puis termine la requête.
function repondreJson($donnees, $statut = 200)
{
    http_response_code($statut);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// L'API est en lecture seule : les méthodes autres que GET reçoivent une erreur 405.
if ($methode !== 'GET') {
    header('Allow: GET');
    repondreJson(['erreur' => 'Seules les requêtes GET sont autorisées.'], 405);
}

// GET /capteurs renvoie le tableau complet, sans lire ni écrire de fichier ou de base.
if ($chemin === 'capteurs') {
    repondreJson($capteurs);
}

// GET /capteurs/3 renvoie le capteur dont l'identifiant est 3.
if (preg_match('#^capteurs/([0-9]+)$#', $chemin, $correspondance)) {
    $id = (int) $correspondance[1];
    foreach ($capteurs as $capteur) {
        if ($capteur['id'] === $id) {
            repondreJson($capteur);
        }
    }

    // L'identifiant a le bon format, mais aucun capteur ne le possède.
    repondreJson(['erreur' => 'Capteur introuvable.', 'id' => $id], 404);
}

// Toute autre adresse n'est pas une route connue de cette API.
repondreJson(['erreur' => 'Route introuvable.'], 404);
