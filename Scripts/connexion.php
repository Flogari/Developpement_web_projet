<html>

<head>
    <Title>Connexion</Title>
</head>

<body>
    <?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    $mysqli = new mysqli("127.0.0.1", "root", "LEGROSPROJET", "projet2025");
    $stmt = $mysqli->prepare("SELECT * FROM `user` WHERE `mail` = ?");
    $stmt->bind_param("s", $_POST["Email"]);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($data = $result->fetch_assoc()) {
        if (password_verify($_POST["Password_login"], $data["mdp"])) {
            session_start();
            $_SESSION['id'] = $data['id'];
            $_SESSION['droit'] = $data['right'];
            $_SESSION['Logged'] = true;
            header("refresh:0.1; url=../index.php");
            exit();
        } else {
            header("refresh:5; url=../login.php");
            echo "Erreur, identifiants incorrectes, vous aller être redirigé(e) vers la page de connexion dans 5 secondes";
            exit();
        }
    } else {
        header("refresh:5; url=../login.php");
        echo "Erreur, identifiants incorrectes, vous aller être redirigé(e) vers la page de connexion dans 5 secondes";
        exit();
    }
    ?>
</body>

</html>