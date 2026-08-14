<?php

function getAnneActif(){
    $pdo = connexionDB();
    $sql = "SELECT *
    FROM anneescolaires 
    where actif = 1 
    ";

    $anneActif = query($pdo,$sql);
    return  $anneActif ;
}