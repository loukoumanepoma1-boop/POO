<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Connexion</title>
</head>
<body>
<center>
	<h1>Connexion</h1>
	<p><?php echo $message; ?></p>
	<form action="" method="POST">
		Login : <input type="text" name="sai_login">
		Mot de passe : <input type="password" name="sai_mdp">
		
		<button name="btn_valider">Valider</button>
	</form>
</center>
</body>
</html>