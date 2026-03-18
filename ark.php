
<?php 
// recuperation des lignes

if (isset($_POST['btn_valider'])) {
	$dossier = scandir('models');

	echo "TOUT LES FICHIER RECUPERER";
	foreach ($dossier  as $key => $value) {

		echo $value.'<br>';
	}
	
						

	//fin du script

	// debut de recuperation des lignes
	foreach ($dossier as $key => $value) {

		if ($value === '.' || $value === '..') {
			continue;
		}

		$chemin = 'models/' . $value;

		if (is_file($chemin) && is_readable($chemin)) {
			echo "<strong>$value :<strong><br>";

			$fichier = fopen($chemin, 'r');
			if ($fichier) {

				while (($ligne = fgets($fichier)) !== false) {
					echo htmlspecialchars($ligne) . "<br>";
			
				}
				fclose($fichier);
			}
}
}
}

 ?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<header>
<form action="" method="POST" enctype="multipart/form-data">
	<center>
	<div class="container header-container" align="center">
		<div class="logo">espace <span>&nbsp de connexion</span></div>

			<div class="auth-buttons">
				<div class="form-group">

					<button class="btn" name="btn_valider">SE CONNECTER</button> </a>
					
</header>
<div class="form-group">
						
						
					
</div>
</div>
	
</form>
<footer>
</body>
</html>