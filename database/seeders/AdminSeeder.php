<?php

declare(strict_types=1);

$config = require __DIR__ . '/../../app/config/database.php';

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=%s',
    $config['host'],
    $config['dbname'],
    $config['charset']
);

try {

    $pdo = new PDO(
        $dsn,
        $config['username'],
        $config['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    $email = 'admin@bridge.com';

    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM utilisateur
         WHERE email = ?"
    );

    $stmt->execute([$email]);

    if ($stmt->fetchColumn() > 0) {

        exit("L'administrateur existe déjà.");

    }

    $password = password_hash(
        'Admin1234',
        PASSWORD_DEFAULT
    );

    $stmt = $pdo->prepare(

        "INSERT INTO utilisateur
        (
            nom,
            prenom,
            email,
            telephone,
            mot_de_passe,
            role,
            statut_compte,
            id_tarif
        )

        VALUES
        (
            ?,
            ?,
            ?,
            NULL,
            ?,
            'ADMIN',
            'ACTIF',
            NULL
        )"

    );

    $stmt->execute([

        'Bridge',
        'Admin',
        $email,
        $password

    ]);

    echo "Administrateur créé avec succès.";

} catch (PDOException $e) {

    die($e->getMessage());

}