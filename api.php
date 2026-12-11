
<?php

// Récupération du chemin demandé dans l'URL
$chemin = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// Configuration du type de réponse par défaut
header('Content-Type: application/json; charset=utf-8');

// Tableau contenant les données des capteurs
$capteurs = [
    ['id' => 1, 'nom' => 'Température salle S206', 'valeur' => 21.5, 'unite' => '°C', 'actif' => true],
    ['id' => 2, 'nom' => 'Humidité salle S206', 'valeur' => 48, 'unite' => '%', 'actif' => true],
    ['id' => 3, 'nom' => 'CO2 salle S206', 'valeur' => 820, 'unite' => 'ppm', 'actif' => false],
    ['id' => 4, 'nom' => 'Luminosité salle S206', 'valeur' => 350, 'unite' => 'lx', 'actif' => true],
];

// ROUTE 1 : Page d'accueil
// Si l'utilisateur accède à http://localhost:8000/
// On lui affiche le fichier index.html.

if ($chemin === '') {

    header('Content-Type: text/html; charset=utf-8');

    // Vérification de l'existence du fichier index.html
    if (file_exists(__DIR__ . '/index.html')) {
        readfile(__DIR__ . '/index.html');
        exit;
    }

    // Si index.html n'existe pas
    http_response_code(404);
    echo "Erreur : fichier index.html introuvable.";
    exit;
}

// ROUTE 2 : API des capteurs
// Si l'utilisateur accède à /api/capteurs
// On renvoie les données des capteurs au format JSON.

if ($chemin === 'api/capteurs') {

    // Conversion du tableau PHP en JSON
    echo json_encode($capteurs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// ROUTE 3 : Route inconnue
// Si aucune route ne correspond à la demande,
// on renvoie une erreur HTTP 404.

http_response_code(404);

echo json_encode([
    'erreur' => 'Route introuvable',
    'message' => 'Cette URL n’existe pas.'
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

exit;

