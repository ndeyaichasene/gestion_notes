<?php

function connexionDB():PDO{
    static $pdo = null;
    if ($pdo == null) {
        $pdo = new PDO(
            "pgsql:host=localhost;dbname=gestion_scolaires",
            "aicha",
            "passer"
            );
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
        $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        if (!$pdo) {
            throw new Exception("Erreur de connexion à la base de données");
        }
    }
    return $pdo;
}

function deconnexionDB(?PDO &$pdo = null): void {
    $pdo = null;
}
function query(PDO $pdo, string $sql, bool $single = true): array {
    $query = $pdo->query($sql);
    $result = $single ? $query->fetch() : $query->fetchAll();
    return $result !== false ? $result : [];
}
function prepare(PDO $pdo, string $sql, array $datas): PDOStatement {
    $statement = $pdo->prepare($sql);
    $statement->execute($datas);
    return $statement;
}

function executeQuery(PDO $pdo, string $sql, array $datas, bool $single = true): array {
    $statement = prepare($pdo, $sql, $datas);
    $result = $single ? $statement->fetch() : $statement->fetchAll();
    return $result !== false ? $result : [];
}

function executeUpdate(PDO $pdo, string $sql, array $datas): int {
    $statement = prepare($pdo, $sql, $datas);
    
    return (str_starts_with(strtoupper(trim($sql)), 'INSERT')) ? (int) $pdo->lastInsertId() : $statement->rowCount();
}

function getAllTables( string $tableName){
    $pdo = connexionDB();
    $sql = "SELECT * FROM $tableName";
    $tableName = query($pdo,$sql,false);
    return $tableName;
}
