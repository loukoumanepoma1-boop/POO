<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Menu</title>
</head>
<body>
<center>
	<h1><?php echo $_SESSION['nom'].' '.$_SESSION['role']; ?></h1>
	<form action="" method="POST">
		<button id="ajouter">Ajouter</button>
	<button id="modifier">Modifier</button>
	<button id="supprimer">Supprimer</button>
	<button name="btn_deconnexion" id="deconnexion">Deconnexion</button>
	</form>
</center>
</body>
</html>