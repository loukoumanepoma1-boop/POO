<?php 
// API WAVE

if(isset($_POST['btn_valider']))
{
	$tel = $_POST['sai_telephone'];
	// demarrer
$ch = curl_init();

// Definir les options
curl_setopt($ch, CURLOPT_URL, 'http://localhost/poo/api/wave/client.php?telephone='.$tel);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// executer
$sol = curl_exec($ch);

echo $sol;

curl_close($ch);


}


 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Paiement</title>
</head>
<body>
<center>
	<h1> Effectuer un paiement</h1>
	<form action="" method="POST">
		Telephone : <input type="text" name="sai_telephone">
		<button name="btn_valider">Valider</button>
	</form>
</center>
</body>
</html>