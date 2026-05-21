<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (!isset($_POST['data_start']) || !isset($_POST['data_end']) || !isset($_POST['time_choice'])) {
	header("refresh:3; url=../index.php");
	echo "erreur, vous n'avez pas selectionner les donnees a telecharger, redirection vers la page principal...";
	exit();
}
$RQ = "SELECT * from `temperature` WHERE `date` BETWEEN '" . $_POST['data_start'] . " 00:00:00.0' AND '" . $_POST['data_end'] . " 23:59:59.9'";
$mysqli = new mysqli("127.0.0.1", "root", "LEGROSPROJET", "projet2025");
$req = $mysqli->query($RQ);
$data = mysqli_fetch_array($req);
if ($data == NULL) {
	header("refresh:3; url=../index.php");
	echo "erreur, vous n'avez pas selectionner les donnees a telecharger, redirection vers la page principal...";
	exit();
}
$flag_data_start = 1;
$limite_temps = 0;
$compteur_moyenne = 0;
$i = 0;
$j = 0;
$line = array();
$moyenne = 0;
if ($_POST['time_choice'] == "Toutes") {
	for ($i = 0; $data != NULL; $i++) {
		$line[$j] = $data['value'] . "°C;" . $data['date'] . ";" . $data['heure'] . "\n\r";
		$data = mysqli_fetch_array($req);
		$j++;
	}
}
if ($_POST['time_choice'] == "Chaque jour") {
	for ($i = 0; $data != NULL; $i++) {
		$moyenne = $moyenne + $data['value'];
		$compteur_moyenne = $compteur_moyenne + 1;
		if ($flag_data_start == 1) {
			$limite_temps = strtotime($data['date']);
			$line[$j] = "°C;Du " . $data['date'];
			$flag_data_start = 0;
		}
		if (strtotime($data['date']) - $limite_temps >= 86400) {
			$moyenne = round(($moyenne / $compteur_moyenne), 1);
			$line[$j] = $moyenne . $line[$j] . " au " . $data['date'] . "\n\r";
			$j++;
			$moyenne = 0;
			$compteur_moyenne = 0;
			$flag_data_start = 1;
		}
		$data = mysqli_fetch_array($req);
	}
}

if ($_POST['time_choice'] == "Chaque semaine") {
	for ($i = 0; $data != NULL; $i++) {
		$moyenne = $moyenne + $data['value'];
		$compteur_moyenne = $compteur_moyenne + 1;
		if ($flag_data_start == 1) {
			$limite_temps = strtotime($data['date']);
			$line[$j] = "°C;Du " . $data['date'];
			$flag_data_start = 0;
		}
		if (strtotime($data['date']) - $limite_temps >= 604800) {
			$moyenne = round(($moyenne / $compteur_moyenne), 1);
			$line[$j] = $moyenne . $line[$j] . " au " . $data['date'] . "\n\r";
			$j++;
			$moyenne = 0;
			$compteur_moyenne = 0;
			$flag_data_start = 1;
		}
		$data = mysqli_fetch_array($req);
	}
}

if ($_POST['time_choice'] == "Chaque mois") {
	for ($i = 0; $data != NULL; $i++) {
		$moyenne = $moyenne + $data['value'];
		$compteur_moyenne = $compteur_moyenne + 1;
		if ($flag_data_start == 1) {
			$limite_temps = strtotime($data['date']);
			$line[$j] = "°C;Du " . $data['date'];
			$flag_data_start = 0;
		}
		if (strtotime($data['date']) - $limite_temps >= 2592000) {
			$moyenne = round(($moyenne / $compteur_moyenne), 1);
			$line[$j] = $moyenne . $line[$j] . " au " . $data['date'] . "\n\r";
			$j++;
			$moyenne = 0;
			$compteur_moyenne = 0;
			$flag_data_start = 1;
		}
		$data = mysqli_fetch_array($req);
	}
}

$NDF = "data_to_download/" . $_POST['data_start'] . "_to_" . $_POST['data_end'] . ".csv";
$file = fopen($NDF, "w+");
if ((file_exists($NDF)) && $j != 0) {
	if ($_POST['time_choice'] == "Toutes") {
		fwrite($file, "TEMPERATURE;DATE;HEURE\n\r");
		for ($i = 0; $i < $j; $i++) {
			fwrite($file, $line[$i]);
		}
	} else {
		fwrite($file, "TEMPERATURE;INTERVALLE ENTRE LES DEUX DATES\n\r");
		for ($i = 0; $i < $j; $i++) {
			if (strlen($line[$i]) >= 30) {
				fwrite($file, $line[$i]);
			}
		}
	}
} else {
	fwrite($file, "NO DATA");
}
fclose($file);

if (file_exists($NDF)) {
	header('Content-Description: File Transfer');
	header('Content-Type: application/octet-stream');
	header('Content-Disposition: attachment; filename="' . basename($NDF) . '"');
	header('Expires: 0');
	header('Cache-Control: must-revalidate');
	header('Pragma: public');
	header('Content-Length: ' . filesize($NDF));
	readfile($NDF);
	exit;
}
