<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
if (!isset($_SESSION['Logged'])) {
    header("refresh:5; url=../login.php");
    echo "Erreur, vous n'êtes pas connecté(e), vous allez être redirigé(e) vers la page de connexion dans 5 secondes";
    exit();
}

$Password_edit_hashed = password_hash($_POST['Password_edit'], PASSWORD_DEFAULT);
$id = $_SESSION['id'];

$mysqli = new mysqli("127.0.0.1", "root", "LEGROSPROJET", "projet2025");
$stmt = $mysqli->prepare("SELECT * FROM `user` WHERE `id` = ?");
$stmt->bind_param("i", $_SESSION["id"]);
$stmt->execute();
$result = $stmt->get_result();
if ($data = $result->fetch_assoc()) {
    if (password_verify($_POST["old_password"], $data["mdp"])) {
        $stmt = $mysqli->prepare("UPDATE `user` SET `mdp` = ? WHERE `user`.`id` = ?");
        $stmt->bind_param("si", $Password_edit_hashed, $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result == FALSE) {
            header("refresh:5; url=../index.php");
            echo "Mot de passe modifie ! Redirection vers la page d'acceuil...";
            exit();
        }
    } else {
        header("refresh:5; url=../compte.php");
        echo "Erreur, ancien mots de passe incorrect, redirection vers la page du compte...";
        exit();
    }
} else {
    header("refresh:5; url=../compte.php");
    echo "Erreur, ancien mots de passe incorrect, redirection vers la page du compte...";
    exit();
}
