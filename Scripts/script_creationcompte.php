<html>

<head>
    <title>Confirmation</title>
</head>

<body>
    <?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    session_start();
    $Password_hashed = password_hash($_POST["Password_create"], PASSWORD_DEFAULT);
    $email = $_POST['email'];

    if (isset($_SESSION['Logged'])) {
        echo "Erreur, vous n'avez pas les droits pour être sur cette page";
    }
    if (isset($_POST["email"]) && isset($_POST["Password_create"]) && isset($_POST["Confirm_Password_create"])) {
        $mysqli = new mysqli("127.0.0.1", "root", "LEGROSPROJET", "projet2025");
        $stmt = $mysqli->prepare("INSERT INTO user (`id`, `mail`, `mdp`, `right`) VALUES(NULL, ?, ?, '1')");
        $stmt->bind_param("ss", $email, $Password_hashed);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        header("refresh:5; url=../nouveau_compte.php");
        echo "Erreur, certains champs n'ont pas été remplis vous allez être redirigé(e) vers la page d'inscription dans 5 secondes";
        exit();
    }
    if ($result == FALSE) {
        header("refresh:3; url=../index.php");
        echo "Confirmation de l'inscription, redirection vers la page d'accueil en cours...";
    } else {
        header("refresh:5; url=../nouveau_compte.php");
        echo "Erreur lors de l'inscription";
        exit();
    }
    ?>
</body>

</html>