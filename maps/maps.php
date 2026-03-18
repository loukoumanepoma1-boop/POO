<?php 
$con = new PDO("mysql:host=localhost;dbname=poo", "root", "");

if (isset($_POST['btn_ajouter'])) {
    $req = $con->prepare("INSERT INTO position VALUES (null, ?, ?)");
    $req->bindParam(1, $_POST['sai_latitude']);
    $req->bindParam(2, $_POST['sai_longitude']);
    $resultat = $req->execute();
    if ($resultat == true) {
        echo 'succes';
    } else {
        echo 'echec';
    }
}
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

        <form action="" method="POST">
            Latitude :<input id="latitude" type="text" name="sai_latitude">
            Longitude :<input id="longitude" type="text" name="sai_longitude">
            <button name="btn_ajouter">ajouter</button>
        </form>
    </center>
    <script>
        function localiser() {
            if (!navigator.geolocation) {
                document.getElementById('output').innerText = 'geolocation non supportée';
                return;
            }
            navigator.geolocation.getCurrentPosition((pos) => {
                document.getElementById('output').innerText = 'latitude:' + pos.coords.latitude + ' Longitude:' + pos.coords.longitude;
                document.getElementById('latitude').value = pos.coords.latitude;
                document.getElementById('longitude').value = pos.coords.longitude;
            }, () => {
                document.getElementById('output').innerText = 'geolocation non supportée';
            });
        }
    </script>
</body>
</html>