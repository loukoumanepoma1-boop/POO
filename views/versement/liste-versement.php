
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Liste-versement</title>
</head>
<body>
	<center>
		<h1>LISTE DES VERSEMENT</h1>
		<table border="1"  cellpadding="15" cellspacing="5">
		<tr>
			<td>Date</td>
			<td>Montant</td>
			<td>Stagiaire-id</td>
		</tr>

		<?php 
		if(!empty($resultat))
		{

			foreach ($resultat as $key => $value) {

		 ?>	
			
		<tr>
			<td><?php echo $value['date']; ?></td>
	
			<td><?php echo $value['montant'];  ?></td>
		
			<td><?php echo $value['stagiaire_id']; ?></td>
		</tr>

	<?php }} ?>
		</table><br><br> &nbsp &nbsp

	</center>

</body>
</html>