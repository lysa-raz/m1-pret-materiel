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
