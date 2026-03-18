<?php 
$conn=new PDO("mysql:host=localhost;dbname=poo","root","");


 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Localisation</title>
</head>
<body onload="localiser()">
	<center>
		<button onclick="localiser()">Obtenir la position</button>
		<p id="output"></p>

		<form>
			Latitude : <input id="latitude" type="text" name="">
		Longitude :<input id="longitude" type="text" name="">
		</form>
		</center>
<script>
	function localiser() 
	{
		if (!navigator.geolocation) {
			document.getElementById('output').innerText='geolocalisation non supportée';
			return;
		}
		navigator.geolocation.getCurrentPosition((pos)=>{
			// position
			document.getElementById('output').innerText='latitude:'+pos.coords.latitude+' Longitude:'+pos.coords.longitude;
			// latitude
			document.getElementById('latitude').value =pos.coords.latitude;
			document.getElementById('longitude').value =pos.coords.longitude;
			
		},()=>{
			document.getElementById('output').innerText='geolocalisation non supportée';
		});
	}
</script>
</body>
</html>