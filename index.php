<!DOCTYPE html>
<head>
  <meta charset="utf-8" name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Projet 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="styles.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
</head>

<>
  <nav class="navbar fixed-top navbar-expand-lg bg-light">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">
        <img src="Medias/icons/acceuil.png" style="width:100px;">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <?php
        session_start();
        if ($_SESSION['Logged'] == true) { ?>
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
          <br>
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
          <?php
        } else { ?>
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
            <?php
          }
            ?>
            </ul>
      </div>
    </div>
  </nav>
  <br><br><br><br><br><br><br>
  <?php
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  $RQ = "SELECT * FROM `temperature` ORDER BY id_temperature DESC LIMIT 0,1";
  $mysqli = new mysqli("127.0.0.1", "root", "LEGROSPROJET", "projet2025");
  $req = $mysqli->query($RQ);
  $data = mysqli_fetch_array($req);
  echo "<div class='temperature-box'>
  <span class='temperature-label'>Température de l'air actuelle</span>
  <span class='temperature-value'>" . round($data['value'], 1) . " °C"
    . "</span></div>";
  mysqli_close($mysqli);
  ?>

  <br>
  <center>
    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
      </div>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="Medias/Image/ajaccio.jpg" class="d-block w-100" alt="...">
          <div class="carousel-caption d-block">
            <h5>Temperature</h5>
            <p>La température à Ajaccio en un clic</p>
          </div>
        </div>
        <div class="carousel-item">
          <img src="Medias/Image/heureux.webp" class="d-block w-100" alt="...">
          <div class="carousel-caption d-block">
            <h5>Consultation</h5>
            <p>Consulter vos données en toute simplicité</p>
          </div>
        </div>
        <div class="carousel-item">
          <img src="Medias/Image/data.jpg" class="d-block w-100" alt="...">
          <div class="carousel-caption d-block">
            <h5>Téléchargement</h5>
            <p>Téléchargement de vos données</p>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Precedent</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Suivant</span>
      </button>
    </div>
  </center>
  <?php
  if (isset($_SESSION['Logged'])) {
    if ($_SESSION['Logged'] == true) {
      echo "<center>
        <div class='form-box'>
        <div class='top-label'>Téléchargement</div>
        <br>
        <form method='post' action='Scripts/script_download.php'>";
      $now = date("Y-m-d");
      echo "Choisir la date de début des données : <br>
       <div class ='date-box'><input class ='date-label' type='date' id='data_start' name='data_start' 
       value='2025-05-06'
       min='2025-05-06' max='" . $now . "'></div><br><br>";
      echo "Choisir la date de fin des donnees : <br>
	     <div class ='date-box'><input class ='date-label' type='date' id='data_end' name='data_end' 
       value='" . $now . "' 
       min='2025-05-06' max='" . $now . "'></div><br><br>";
  ?>
      Choisir les températures sélectionner : <select class="select-label" name="time_choice" id="time_choice" required="required">
        <option selected></option>
        <option>Toutes</option>
        <option>Chaque jour</option>
        <option>Chaque semaine</option>
        <option>Chaque mois</option>
      </select>
      <br><br>
      <input type="submit" name="submit" class="button-label" value="Télécharger" id="submit">
      <br>
      <INPUT TYPE="RESET" class="cancel-button-label" VALUE="Annuler"><br><br>
      </form>
      </center>
      </div>
  <?php
    }
  } else {
    echo "<center><div class='no-download'>Veuillez vous connecter afin de télécharger les données</div></center>";
  }
  ?>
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
  <div class="top">
    <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" fill="currentColor" class="bi bi-arrow-up-circle" viewBox="0 0 16 16">
      <path fill-rule="evenodd" d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8m15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-7.5 3.5a.5.5 0 0 1-1 0V5.707L5.354 7.854a.5.5 0 1 1-.708-.708l3-3a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 5.707z" />
    </svg>
  </div>
  </body>
  <script>
    const button_to_top = document.querySelector(".top");
    button_to_top.addEventListener("click", () => {
      window.scrollTo({
        top: 0,
        left: 0,
        behavior: "smooth"
      })
    })
  </script>

  </html>