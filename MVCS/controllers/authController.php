<?php

require_once "models/usersModel.php";

/* =========================================================
   GESTION DE LA SESSION
   ========================================================= */

/**
 * Démarre la session PHP si elle n'est pas déjà démarrée.
 * A appeler en tout début de script (fait dans index.php).
 */
function startSession()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Vérifie si un utilisateur est actuellement connecté.
 * Retourne true/false.
 */
function isLoggedIn()
{
    startSession();
    return isset($_SESSION['user_id']);
}

/**
 * Oblige l'utilisateur à être connecté pour accéder à une page.
 * Si non connecté, redirige vers la page de connexion.
 */
function requireLogin()
{
    // On essaie d'abord de reconnecter via le cookie "remember me"
    checkRememberMeCookie();

    if (!isLoggedIn()) {
        header("Location: login");
        exit;
    }
}

/**
 * Enregistre les informations de l'utilisateur connecté en session.
 */
function setUserSession($user)
{
    startSession();
    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email']    = $user['email'];
}

/**
 * Renvoie le nom d'utilisateur actuellement connecté (ou null).
 */
function getCurrentUsername()
{
    startSession();
    return $_SESSION['username'] ?? null;
}


/* =========================================================
   GESTION DU COOKIE "SE SOUVENIR DE MOI"
   ========================================================= */

define("REMEMBER_COOKIE_NAME", "remember_me_token");
define("REMEMBER_COOKIE_DURATION", 60 * 60 * 24 * 30); // 30 jours

/**
 * Crée un cookie "se souvenir de moi" pour l'utilisateur donné
 * et enregistre le token correspondant en base de données.
 */
function setRememberMeCookie($userId)
{
    $token = bin2hex(random_bytes(32));
    updateRememberToken($userId, $token);

    setcookie(
        REMEMBER_COOKIE_NAME,
        $token,
        [
            'expires'  => time() + REMEMBER_COOKIE_DURATION,
            'path'     => '/',
            'httponly' => true,   // inaccessible en JavaScript (sécurité)
            'samesite' => 'Lax'
        ]
    );
}

/**
 * Supprime le cookie "se souvenir de moi" (et son token en BDD).
 */
function deleteRememberMeCookie()
{
    if (isset($_COOKIE[REMEMBER_COOKIE_NAME])) {
        $user = getUserByRememberToken($_COOKIE[REMEMBER_COOKIE_NAME]);
        if ($user) {
            updateRememberToken($user['id'], null);
        }
        // On supprime le cookie en mettant une date d'expiration passée
        setcookie(REMEMBER_COOKIE_NAME, '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        unset($_COOKIE[REMEMBER_COOKIE_NAME]);
    }
}

/**
 * Si l'utilisateur n'est pas en session mais possède un cookie valide,
 * on le reconnecte automatiquement (cas : il a fermé son navigateur).
 */
function checkRememberMeCookie()
{
    if (!isLoggedIn() && isset($_COOKIE[REMEMBER_COOKIE_NAME])) {
        $user = getUserByRememberToken($_COOKIE[REMEMBER_COOKIE_NAME]);
        if ($user) {
            setUserSession($user);
        }
    }
}


/* =========================================================
   ACTIONS : INSCRIPTION / CONNEXION / DECONNEXION
   ========================================================= */

/**
 * Traite l'inscription d'un nouvel utilisateur.
 */
function registerUser($username, $email, $password, $passwordConfirm, $acceptPrivacy = false)
{
    // Vérification de l'acceptation des conditions de confidentialité
    if (!$acceptPrivacy) {
        throw new Exception("Vous devez accepter les conditions de confidentialité pour vous inscrire !");
    }

    // Vérification de la correspondance des mots de passe
    if ($password !== $passwordConfirm) {
        throw new Exception("Les mots de passe ne correspondent pas !");
    }

    // Vérification de la longueur minimale du mot de passe
    if (strlen($password) < 6) {
        throw new Exception("Le mot de passe doit contenir au moins 6 caractères !");
    }

    // Vérification du format de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("L'adresse email n'est pas valide !");
    }

    // Vérification de l'unicité du nom d'utilisateur
    if (getUserByUsername($username)) {
        throw new Exception("Ce nom d'utilisateur est déjà utilisé !");
    }

    // Vérification de l'unicité de l'email
    if (getUserByEmail($email)) {
        throw new Exception("Cette adresse email est déjà utilisée !");
    }

    if (createUserDB($username, $email, $password)) {
        header("Location: login?registered=1");
        exit;
    } else {
        throw new Exception("Echec de la création du compte !");
    }
}

/**
 * Traite la connexion d'un utilisateur.
 */
function loginUser($username, $password, $rememberMe = false)
{
    $user = getUserByUsername($username);

    if (!$user || !password_verify($password, $user['password'])) {
        throw new Exception("Nom d'utilisateur ou mot de passe incorrect !");
    }

    setUserSession($user);

    if ($rememberMe) {
        setRememberMeCookie($user['id']);
    }

    header("Location: home");
    exit;
}

/**
 * Déconnecte l'utilisateur : détruit la session et le cookie "remember me".
 */
function logoutUser()
{
    startSession();

    deleteRememberMeCookie();

    // On vide puis détruit la session
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    session_destroy();

    header("Location: login");
    exit;
}
