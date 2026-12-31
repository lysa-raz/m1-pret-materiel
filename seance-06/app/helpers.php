<?php
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    $classes = [
        'Disponible' => 'text-bg-success',
        'Prêté'      => 'text-bg-warning',
        'En panne'   => 'text-bg-danger',
    ];

    return $classes[$etat] ?? 'text-bg-secondary';
}

function url(string $chemin, array $parametres = []): string
{
    return $parametres === [] ? $chemin : $chemin . '?' . http_build_query($parametres);
}

function afficher(string $gabarit, array $donnees, string $titre): void
{
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre, 'chemin' => parse_url(Flight::request()->url, PHP_URL_PATH)]);
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    Flight::response()->status($code);
    afficher('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    Flight::stop();
    exit;
}
