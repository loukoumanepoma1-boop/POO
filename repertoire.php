<?php 
//Creer un repertoire 
//mkdir("DG");

//Pour voir le nombre d'elements dans un repertoire

$dossier=scandir("controllers");
foreach ($dossier as $key => $value) {
	echo $key.'-'. $value.'<br>';
}



 ?>

 Un petit bouton qui va récupérer tous les repertoires models avec scandir , lire tous les fichiers, recherche si j’ai tel mot il fait sortir
Fichier= hack.php-

