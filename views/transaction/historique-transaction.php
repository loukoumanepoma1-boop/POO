
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Liste-stagiaire</title>
</head>
<body>
	<center>
		<h1>Historique des transactions</h1>
		<table border="1"  cellpadding="15" cellspacing="5">
		<tr>
			<td>Numero</td>
			<td>Date</td>
			<td>Heure</td>
			<td>Montant</td>
			<td>Expediteur</td>
			<td>Destinateur</td>
			<td>Type</td>
			<td>Etat</td>
		</tr>

		<?php 
		if(!empty($resultat))
		{

			foreach ($resultat as $key => $value) {

		 ?>	
			
		<tr>
			<td><?php echo $value['numero']; ?></td>
	
			<td><?php echo $value['Date']; ?></td>
		
			<td><?php echo $value['heure']; ?></td>

			<td><?php echo $value['montant']; ?></td>

			<td><?php echo $value['expediteur']; ?></td>

			<td><?php echo $value['destinateur']; ?></td>

			<td><?php echo $value['type']; ?></td>
			
			<td><?php echo $value['etat']; ?></td>
		</tr>

	<?php }} ?>
		</table><br><br> &nbsp &nbsp

	</center>

</body>
</html>