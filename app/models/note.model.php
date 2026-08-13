<?php

define('SQL', "SELECT 
        ROUND(
            COALESCE(AVG(moyenne_eleve), 0),
            2
        )::float AS moyenne_general
    FROM (
        SELECT 
            ev.inscription_id,

            ROUND(
                AVG(
                    (
                        COALESCE(ev.devoir1, 0)
                        + COALESCE(ev.devoir2, 0)
                        + 2 * COALESCE(ev.composition, 0)
                    ) / 4.0
                ),
                2
            ) AS moyenne_eleve

        FROM evaluations ev

        INNER JOIN inscriptions i
            ON i.id = ev.inscription_id

        WHERE i.classe_id = :classe_id
          AND ev.matiere_id = :matiere_id
          AND ev.periode_id = :periode_id
          AND i.annee_id = :annee_id

        GROUP BY ev.inscription_id
    ) AS moyennes
");

function getMoyenneGeneral(int $classeId, int $matiereId, int $periodeId, int $anneeId) {
    $pdo = connexionDB();
    $moyenne = executeQuery(
        $pdo,
        SQL,
        [
            'classe_id' => $classeId,
            'matiere_id' => $matiereId,
            'periode_id' => $periodeId,
            'annee_id'=>$anneeId
        ],
        false
    );
  
    return $moyenne[0];
}

function getAnneActif(){
    $pdo = connexionDB();
    $sql = "SELECT *
    FROM anneescolaires 
    where actif = 1 
    ";

    $anneActif = query($pdo,$sql);
    return  $anneActif ;
}

function getNotesByClasse(){
    
}