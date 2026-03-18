<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Formulaire-versement </title>
</head>
<body>
	<center>
		<h1>Enregistrement des versements </h1>

		<form action="" method="POST">
			Saisir l'id-stagiaire : <input type="text" name="sai_rechercher">
			<button name="btn_rechercher">Rechercher</button>
			<table>
				<tr>
					<td>Montant :</td>
					<td><input type="text" name="sai_montant" value="<?php echo $montant; ?>"></td>
				</tr>
				<tr>
					<td>date :</td>
					<td><input type="date" name="sai_date" value="<?php echo $date; ?>"></td>
				</tr>
				<tr>
					<td>Stagiaire_id :</td>
					<td><input type="text" name="sai_stagiaire_id" value="<?php echo $stagiaire_id; ?>"></td>
				</tr>
			
		</table>
		<button name="btn_ajouter">Ajouter</button>
		<button name="btn_modifier">Modifier</button>
		<button name="btn_supprimer">Supprimer</button>
		<button ><a href="http://localhost/poo/search/versement/liste">Liste</button></a>
		</form>
	</center>

</body>
</html>