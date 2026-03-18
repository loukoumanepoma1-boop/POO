
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Liste-stagiaire</title>
</head>
<body>
	<center>
		<h1>LISTE DES STAGIAIRES</h1>
		<table border="1"  cellpadding="15" cellspacing="5">
		<tr>
			<td>Matricule</td>
			<td>Nom</td>
			<td>Prenom</td>
		</tr>

		<?php 
		if(!empty($resultat))
		{

			foreach ($resultat as $key => $value) {

		 ?>	
			
		<tr>
			<td><?php echo $value['matricule']; ?></td>
	
			<td><?php echo $value['nom']; ?></td>
		
			<td><?php echo $value['prenom']; ?></td>
		</tr>

	<?php }} ?>
		</table><br><br> &nbsp &nbsp

	</center>

</body>
</html>