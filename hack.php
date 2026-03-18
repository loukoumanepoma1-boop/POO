<?php 

if(isset($_POST['btn_valider'])){

	$lol=scandir("models");
foreach ($lol as $key => $value) {
	echo $key.'-'. $value.'<br>';
}




}


 ?>





<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Hacking</title>
</head>
<body>
	<form method="POST" action="">
		<center>
			<button name="btn_valider">Valider</button>
		</center>
	</form>

</body>
</html>

