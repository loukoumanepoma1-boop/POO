<?php
$con=new PDO("mysql:host=localhost;dbname=POO","root","");

if (isset($_POST['btn_ajouter'])) {
    $req=$con->prepare("INSERT INTO position VALUES (null,?,?)");
    $req->bindParam(1,$_POST['sai_latitude']);
    $req->bindParam(2,$_POST['sai_longitude']);
    $result=$req->execute();
    if ($result==true) {
        echo 'succes';
    } else {
        echo 'echec';
    }
}

$sol=$con->prepare("SELECT * FROM position");
$sol->execute();
$result=$sol->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Map</title>
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <style>
        #map {
            height: 100vh;
            width: 100%;
        }
    </style>
</head>
<body onload="localiser()">

            <center>
            <p id="output" ></p>

            <form action="" method="POST" > 
                Latitude : <input type="text" id="latitude" name="sai_lat">
                Longitude : <input type="text" id="longitude" name="sai_lon">
                <button name="btn_ajouter" >Ajouter</button>
            </form>
            <br>
            <h1>Localisation</h1>
    
<div id="map"></div>
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Initialisation de la carte
    var map = L.map('map').setView([7.671776856087502, -5.016381218101206], 12); // Coordonnées par défaut (Bouaké)
    // Ajout de la couche OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // Positions envoyées depuis PHP vers JS
    var positions = <?php echo json_encode($result); ?>;

    // Ajout des marqueurs
    positions.forEach(function(pos) {
        L.marker([pos.latitude, pos.longitude])
            .addTo(map)
            .bindPopup("ID : " + pos.id + "<br>Lat : " + pos.latitude + "<br>Long : " + pos.longitude);
    });
</script>
            </center>


        <script>
            function localiser(){
                if (!navigator.geolocation) {
                    document.getElementById('output').innerText='Geolocalisation non supporter';
                    return;
                }
                navigator.geolocation.getCurrentPosition((POS)=>{
                    document.getElementById('output').innerText='Latitude: ' + POS.coords.latitude + ' et ' + 'longitude: ' + POS.coords.longitude;
                    document.getElementById('latitude').value= POS.coords.latitude;
                    document.getElementById('longitude').value= POS.coords.longitude;
                },()=>{
                    document.getElementById('output').innerText='Geolocalisation non supporter';
                });
            }
        </script>
</body>
</html>