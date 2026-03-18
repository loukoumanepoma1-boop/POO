<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>CRUD </title>
</head>
<body>
	<center>
		<h1>Enregistrement des stagiaires</h1>

		<form action="" method="POST">
			Saisir matricule : <input type="text" name="sai_rechercher">
			<button name="btn_rechercher">Rechercher</button>
			<table>
				<tr>
					<td>Matricule :</td>
					<td><input type="text" name="sai_matricule" value="<?php echo $matricule; ?>"></td>
				</tr>
				<tr>
					<td>Nom :</td>
					<td><input type="text" name="sai_nom" value="<?php echo $nom; ?>"></td>
				</tr>
				<tr>
					<td>Prenoms :</td>
					<td><input type="text" name="sai_prenom" value="<?php echo $prenom; ?>"></td>
				</tr>
			
		</table>
		<button name="btn_ajouter">Ajouter</button>
		<button name="btn_modifier">Modifier</button>
		<button name="btn_supprimer">Supprimer</button>
		<button><a href="http://localhost/poo/search/versement/enregistrement">Suivant</button></a>
		<button><a href="http://localhost/poo/search/stagiaire/liste">Liste</button></a>
		</form>
	</center>

</body>
</html>