<?php

require_once "models/pdoModel.php";

/**
 * Crée la table "users" si elle n'existe pas encore.
 * Appelée automatiquement avant toute opération sur les utilisateurs.
 */
function createUsersTableIfNotExists()
{
    $req = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        remember_token VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    setDB()->exec($req);
}

/**
 * Récupère un utilisateur par son nom d'utilisateur.
 */
function getUserByUsername($username)
{
    createUsersTableIfNotExists();
    $req = "SELECT * FROM users WHERE username = :username";
    $stmt = setDB()->prepare($req);
    $stmt->bindParam(":username", $username, PDO::PARAM_STR);
    $stmt->execute();
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    return $data;
}

/**
 * Récupère un utilisateur par son email.
 */
function getUserByEmail($email)
{
    createUsersTableIfNotExists();
    $req = "SELECT * FROM users WHERE email = :email";
    $stmt = setDB()->prepare($req);
    $stmt->bindParam(":email", $email, PDO::PARAM_STR);
    $stmt->execute();
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    return $data;
}

/**
 * Récupère un utilisateur par son id.
 */
function getUserById($id)
{
    createUsersTableIfNotExists();
    $req = "SELECT * FROM users WHERE id = :id";
    $stmt = setDB()->prepare($req);
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    return $data;
}

/**
 * Récupère un utilisateur grâce à son "remember token" (utilisé pour le cookie "se souvenir de moi").
 */
function getUserByRememberToken($token)
{
    createUsersTableIfNotExists();
    $req = "SELECT * FROM users WHERE remember_token = :token";
    $stmt = setDB()->prepare($req);
    $stmt->bindParam(":token", $token, PDO::PARAM_STR);
    $stmt->execute();
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    return $data;
}

/**
 * Crée un nouvel utilisateur dans la base de données.
 * Le mot de passe est haché avant l'insertion (jamais stocké en clair).
 */
function createUserDB($username, $email, $password)
{
    createUsersTableIfNotExists();
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $req = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
    $stmt = setDB()->prepare($req);
    $stmt->bindParam(":username", $username, PDO::PARAM_STR);
    $stmt->bindParam(":email", $email, PDO::PARAM_STR);
    $stmt->bindParam(":password", $hashedPassword, PDO::PARAM_STR);
    $stmt->execute();
    $stmt->closeCursor();
    return true;
}

/**
 * Enregistre (ou efface) le token "remember me" d'un utilisateur en BDD.
 */
function updateRememberToken($id, $token)
{
    $req = "UPDATE users SET remember_token = :token WHERE id = :id";
    $stmt = setDB()->prepare($req);
    $stmt->bindParam(":token", $token, PDO::PARAM_STR);
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $stmt->closeCursor();
    return true;
}
