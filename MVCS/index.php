<?php

require_once "controllers/pagesController.php";
require_once "controllers/crudController.php";
require_once "controllers/apiController.php";
require_once "controllers/utilities.php";
require_once "controllers/authController.php";

// On démarre la session en tout début de script
startSession();

// On tente une reconnexion automatique via le cookie "se souvenir de moi"
checkRememberMeCookie();

define("ROOT", str_replace("index.php", "", (isset($_SERVER['HTTPS']) ? 'https' : 'http') . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['PHP_SELF']));


try {

    if (empty($_GET['page'])) {
        $page = "home";
    } else {
        $path = explode("/", filter_var($_GET["page"], FILTER_SANITIZE_URL));
        $page = $path[0];
    }

    switch ($page) {

        // ===== ROUTES PUBLIQUES (accessibles sans connexion) =====
        case "login":
            loginPage();
            break;

        case "loginAction":
            try {
                $username = htmlspecialchars($_POST["username"]);
                $password = $_POST["password"]; // pas de htmlspecialchars sur le mdp brut avant vérification
                $rememberMe = isset($_POST["remember_me"]);
                loginUser($username, $password, $rememberMe);
            } catch (Exception $e) {
                loginPage($e->getMessage());
            }
            break;

        case "register":
            registerPage();
            break;

        case "registerAction":
            try {
                $username = htmlspecialchars($_POST["username"]);
                $email = htmlspecialchars($_POST["email"]);
                $password = $_POST["password"];
                $passwordConfirm = $_POST["password_confirm"];
                $acceptPrivacy = isset($_POST["accept_privacy"]);
                registerUser($username, $email, $password, $passwordConfirm, $acceptPrivacy);
            } catch (Exception $e) {
                registerPage($e->getMessage());
            }
            break;

        case "logout":
            logoutUser();
            break;

        // ===== ROUTES PROTEGEES (connexion obligatoire) =====
        case "home":
            requireLogin();
            homePage();
            break;

        case "add_character_page":
            requireLogin();
            addCharacterPage();
            break;

        case "createNewCharacter":
            requireLogin();
            // showArray($_POST);
            //  on sécurise nos informations !
            $name = htmlspecialchars($_POST["name"]);
            $image = htmlspecialchars($_POST["image"]);
            $health = htmlspecialchars($_POST["health"]);
            $magic = htmlspecialchars($_POST["magic"]);
            $power = htmlspecialchars($_POST["power"]);
            $side = htmlspecialchars($_POST["side"]);
            if (
                empty($name) ||
                empty($image) ||
                empty($health) ||
                empty($magic) ||
                empty($power) ||
                empty($side)
            ) {
                throw new Exception("Tous les champs sont obligatoires !");
            }
            createCurrentCharacter($name, $image, $health, $magic, $power, $side);
            break;

        case "delete_character":
            requireLogin();
            $id = $_POST['id'];
            deleteCharacter($id);

            break;

        case "modify_character":
            requireLogin();
            // showArray($_POST);
            $id = $_POST['id'];
            updateCharacterPage($id);
            break;

        case "updateCharacter":
            requireLogin();
            $id = $_POST["id"];
            $name = htmlspecialchars($_POST["name"]);
            $image = htmlspecialchars($_POST["image"]);
            $health = htmlspecialchars($_POST["health"]);
            $magic = htmlspecialchars($_POST["magic"]);
            $power = htmlspecialchars($_POST["power"]);
            $side = htmlspecialchars($_POST["side"]);
            if (
                empty($name) ||
                empty($image) ||
                empty($health) ||
                empty($magic) ||
                empty($power) ||
                empty($side)
            ) {
                throw new Exception("Tous les champs sont obligatoires !");
            }
            updateCurrentCharacter($id, $name, $image, $health, $magic, $power, $side);
            break;

        case "lightFighters":
            requireLogin();
            lightCharactersPage();
            break;

        case "darkFighters":
            requireLogin();
            darkCharactersPage();
            break;

        case "api_characters":
            apiCharacters();
            break;



        default:
            throw new Exception("La page n'existe pas !");
    }
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
