<?php 
// API WAVE

if(isset($_POST['btn_valider']))
{

	$tab = array('telephone' => $_POST['sai_telephone'], 
                 'solde' => $_POST['sai_solde'],
                  'client' => $_POST['sai_client']);

  $data =  http_build_query($tab);

	// demarrer
$ch = curl_init();

// Definir les options
curl_setopt($ch, CURLOPT_URL, 'http://localhost/poo/api/wave/ajout-client.php');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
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
	<h1> Nouveau client</h1>
	<form action="" method="POST">
		Telephone : <input type="text" name="sai_telephone">
		Solde : <input type="text" name="sai_solde">
		Client : <input type="text" name="sai_client">
		<button name="btn_valider">Valider</button>
	</form>
</center>
</body>
</html>