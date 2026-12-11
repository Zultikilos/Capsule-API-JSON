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

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['erreur' => 'Méthode non autorisée'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($chemin === 'capteurs') {
    http_response_code(200);
    echo json_encode($capteurs, JSON_UNESCAPED_UNICODE);
    exit;
}

$segments = explode('/', $chemin);

if (count($segments) === 2 && $segments[0] === 'capteurs') {
    $idParam = $segments[1];

    if (ctype_digit($idParam)) {
        $idCible = (int) $idParam;

        foreach ($capteurs as $capteur) {
            if ($capteur['id'] === $idCible) {
                http_response_code(200);
                echo json_encode($capteur, JSON_UNESCAPED_UNICODE);
                exit;
            }
        }
    }

    http_response_code(404);
    echo json_encode(['erreur' => 'Capteur introuvable'], JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(404);
echo json_encode(['erreur' => 'Route introuvable'], JSON_UNESCAPED_UNICODE);

