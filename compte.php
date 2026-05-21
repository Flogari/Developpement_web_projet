<script type="text/javascript">
    var confirm1 = 0;
    var confirm2 = 0;
    var check = function() {
        if (document.getElementById('Password_edit').value == document.getElementById('Confirm_Password_edit').value) {
            document.getElementById('message').style.color = 'green';
            document.getElementById('message').textContent = 'Les mots de passe correspondent !';
            confirm1 = 1;
        } else {
            document.getElementById('message').style.color = 'red';
            document.getElementById('message').textContent = 'Les mots de passe ne correspondent pas';
            confirm1 = 0;
        }
        if (document.getElementById('Password_edit').value.length >= 5) {
            document.getElementById('message2').style.color = 'green';
            document.getElementById('message2').textContent = 'Le mot de passe a assez de caractères minimum !';
            confirm2 = 1;
        } else {
            document.getElementById('message2').style.color = 'red';
            document.getElementById('message2').textContent = 'Le mot de passe n\'a pas assez de caractères minimum !';
            confirm2 = 0;
        }
        if ((confirm1 == 1) && (confirm2 == 1)) {
            document.getElementById('submit').disabled = false;
            document.getElementById('submit').className = "button-label";
        } else {
            document.getElementById('submit').disabled = true;
            document.getElementById('submit').className = "button-label-disable";
        }
    }

    function Show(i) {
        if (i === 0) {
            var option = document.getElementById("old_password");
            if (option.type === "password") {
                option.type = "text";
            } else {
                option.type = "password";
            }
        } else if (i === 1) {
            var option = document.getElementById("Password_edit");
            if (option.type === "password") {
                option.type = "text";
            } else {
                option.type = "password";
            }
        } else if (i === 2) {
            var option = document.getElementById("Confirm_Password_edit");
            if (option.type === "password") {
                option.type = "text";
            } else {
                option.type = "password";
            }
        }
    }
</script>
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
if (!isset($_SESSION['Logged'])) {
    header("refresh:5; url=login.php");
    echo "Erreur, vous n'êtes pas connecté(e), vous allez être redirigé(e) vers la page de connexion dans 5 secondes";
    exit();
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<head>
    <meta charset="utf-8" name="viewport" content="width=device-width, initial-scale=1.0" />
    <Title>
        Mon compte
    </Title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
</head>

<body>
    <nav class="navbar fixed-top navbar-expand-lg bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <img src="Medias/icons/acceuil.png" style="width:100px;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item active">
                        <a href="compte.php">
                            <button type="button" class="btn btn-outline-info">Mon compte
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-person" viewBox="0 0 16 16">
                                    <path d="M12 1a1 1 0 0 1 1 1v10.755S12 11 8 11s-5 1.755-5 1.755V2a1 1 0 0 1 1-1zM4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z" />
                                    <path d="M8 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
                                </svg>
                            </button>
                        </a>
                    </li>
                </ul>
                <ul class="ms-auto">
                    <li class="nav-item active">
                        <a href="Scripts/logout.php">
                            <button type="button" class="btn btn-outline-danger pull-right">Se déconnecter
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-in-right" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M6 3.5a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 0-1 0v2A1.5 1.5 0 0 0 6.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-8A1.5 1.5 0 0 0 5 3.5v2a.5.5 0 0 0 1 0z" />
                                    <path fill-rule="evenodd" d="M11.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H1.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z" />
                                </svg>
                            </button></a>
                    </li>
            </div>
        </div>
    </nav>
    <br><br><br><br><br><br><br>
    <center>
        <div class="form-box">
            <div class="top-label">Modifier mon mot de passe</div>
            <br>
            <form method="post" action="Scripts/edit_password.php">
                <p>
                    <input class="input-label" type="password" name="old_password" id="old_password" size="128" required="required" placeholder="Ancien mot de passe" />
                    <br><br>
                    <input class="checkbox-label" type="checkbox" onclick="Show(0);"> Afficher le mot de passe
                    <br><br><br>
                    <input class="input-label" type="password" name="Password_edit" id="Password_edit" size="128" required="required" onkeyup='check();' placeholder="Nouveau mot de passe">
                    <br><br>
                    <input class="checkbox-label" type="checkbox" onclick="Show(1);"> Afficher le mot de passe
                    <br><br><br>
                    <input class="input-label" type="password" name="Confirm_Password_edit" id="Confirm_Password_edit" size="128" required="required" onkeyup='check();' placeholder="Confirmer nouveau mot de passe">
                    <br><br>
                    <input class="checkbox-label" type="checkbox" onclick="Show (2);"> Afficher le mot de passe
                    <br><br><br>
                    <span id='message'></span><br><br>
                    <span id='message2'></span><br><br>
                    <input type="submit" name="submit" class="button-label-disable" value="Confirmer" id="submit" disabled>
                    <br>
                    <INPUT TYPE="RESET" class="cancel-button-label" VALUE="Annuler"><br><br>
                </p>
            </form>
        </div>
    </center>
    <footer>
        <div class=footer-contenu>
            <div class="footer-contact">
                <h2>Commercial</h2>
                <ul>
                    <li>06 07 08 09 10</li>
                    <li>contact@temp.fr</li>
                    <li>69 Rue de la route, 20167 Alata BAT A</li>
                </ul>
            </div>
            <div class="espace footer-service">
                <h2>Solutions</h2>
                <ul>
                    <li><a href="#">Capteur de temperature</a></li>
                    <li><a href="#">Consultation cloud</a></li>
                    <li><a href="#">Téléchargement</a></li>
                </ul>
            </div>
            <div class="espace footer-sav">
                <h2>SAV 7j/7</h2>
                <ul>
                    <li>04 95 99 99 99</li>
                    <li>sav@temp.fr</li>
                    <li>69 Rue de la route, 20167 Alata BAT B</li>
                </ul>
            </div>
        </div>
        <center>Copyright © 2025 TEMP
            Developed and designed by TEMP CORP
        </center>
    </footer>
</body>

</html>