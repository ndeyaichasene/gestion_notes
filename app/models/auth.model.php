<?php

function findUserByEmail(string $email)
{
    $pdo = connexionDB();

    $sql = "SELECT 
                u.*,
                r.nomRole
            FROM utilisateurs u
            INNER JOIN roles r ON u.role_id = r.id
            WHERE u.email = :email";

    $user = executeQuery($pdo, $sql, [
        'email' => $email
    ]);

    return $user;
}