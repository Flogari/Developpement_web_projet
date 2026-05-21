<html>

<head>
  <meta charset="utf-8" name="viewport" content="width=device-width, initial-scale=1.0" />
  <Title>
    Connexion
  </Title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="styles.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
</head>

<body>
  <script type="text/javascript">
    function Show() {
      var option = document.getElementById("Password_login");
      if (option.type === "password") {
        option.type = "text";
      } else {
        option.type = "password";
      }
    }
  </script>
  <?php
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  if (isset($_SESSION['Logged'])) {
    header("refresh:3; url=index.php");
    echo "Erreur, vous êtes déjà connecté(e)";
    exit();
  }
  ?>
  <nav class="navbar fixed-top navbar-expand-lg bg-light">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">
        <img src="Medias/icons/acceuil.png" style="width:100px;">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item active">
            <a href="login.php">
              <button type="button" class="btn btn-outline-primary">Se connecter
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-square" viewBox="0 0 16 16">
                  <path fill-rule="evenodd" d="M15 2a1 1 0 0 0-1-1H2a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1zM0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm4.5 5.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5z" />
                </svg>
              </button>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <br><br><br><br><br><br>
  <center>
    <div class="form-box">
      <div class="top-label">Se connecter</div>
      <br>
      <form method="post" action="Scripts/connexion.php">
        <p>
        </p>
        <input class="input-label" type="email" name="Email" id="Email" size="64" placeholder="E-mail" />
        <br><br><br>
        <input class="input-label" type="password" name="Password_login" id="Password_login" size="64" placeholder="Mot de passe"> <br><br>
        <input class="checkbox-label" type="checkbox" onclick="Show();"> Afficher le mot de passe<br>
        <br>
        <INPUT TYPE="SUBMIT" class="button-label" VALUE="Se connecter">
        <br>
        <INPUT class="cancel-button-label" TYPE="RESET" VALUE="Annuler">
      </form>
      <h2>ou</h2>
      <br>
      <div class="create-box">
        <a class="create-label" href="nouveau_compte.php">Créer un compte</a>
      </div>
      <br>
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