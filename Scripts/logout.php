<html>

<head>
	<meta charset="utf-8">
	</meta>
	<Title>
		Déconnexion
	</Title>
</head>

<body>
	<?php
	ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);
	session_start();
	session_unset();
	session_destroy();
	session_write_close();
	header("refresh:0.1, url=../index.php");
	exit();
	?>
</body>

</html>