<?php

require_once __DIR__ . "/controller.controller.php";
require_once dirname(__DIR__) . "/models/note.model.php";

function dashboard()
{
    $classes = getAllTables('classes');
    $periodes = getAllTables('periodes');
    $matieres = getAllTables('matieres');
    $anneActif = getAnneActif();

    // Valeurs par défaut
    $classeId = $classes['id'] ?? 0;
    $matiereId = $matieres['id'] ?? 0;
    $periodeId = $periodes['id'] ?? 0;
    $anneeId = $anneActif['id'] ?? 0;

    $moyenneGeneral = 0;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $classeId = (int) $_POST['classe_id'];
        
        $matiereId = (int) $_POST['matiere_id'];
        $periodeId = (int) $_POST['periode_id'];

        $moyenneGeneral = getMoyenneGeneral( $classeId, $matiereId, $periodeId,$anneeId);
        // var_dump($moyenneGeneral);die;
    }

    renderView('note.html.php', [
        'classes' => $classes,
        'periodes' => $periodes,
        'matieres' => $matieres,

        'classeId' => $classeId,
        'matiereId' => $matiereId,
        'periodeId' => $periodeId,

        'moyenneGeneral' => $moyenneGeneral
    ]);
}
