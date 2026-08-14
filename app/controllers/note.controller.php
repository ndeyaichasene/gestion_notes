<?php

require_once __DIR__ . "/controller.controller.php";
require_once dirname(__DIR__) . "/models/note.model.php";
require_once dirname(__DIR__) . "/models/annee.model.php";

function dashboard()
{
    $classes = getAllTables('classes');
    $periodes = getAllTables('periodes');
    $matieres = getAllTables('matieres');
    $anneActif = getAnneActif();

    setSession('annee', $anneActif['id']);

    $moyenneGeneral = [
        'moyenne_general' => 0
    ];

    $notesEleves = [];

    $anneeId = getSession('annee');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $classeId = (int) ($_POST['classe_id'] ?? 0);
        $matiereId = (int) ($_POST['matiere_id'] ?? 0);
        $periodeId = (int) ($_POST['periode_id'] ?? 0);

        if ($classeId > 0 && $matiereId > 0 && $periodeId > 0) {

            $moyenneGeneral = getMoyenneGeneral(
                $classeId,
                $matiereId,
                $periodeId,
                $anneeId
            );

            $notesEleves = getNotesByClasse(
                $classeId,
                $matiereId,
                $periodeId,
                $anneeId
            );
        }
    }

    renderView('note', [
        'classes' => $classes,
        'periodes' => $periodes,
        'matieres' => $matieres,
        'anneActif' => $anneActif,
        'notesEleves' => $notesEleves,
        'moyenneGeneral' => $moyenneGeneral
    ]);
}