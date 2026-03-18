<?php 
$fichier=fopen("DG.TXT", "r");
//Lecture caractere par caractere
//echo fgetc($fichier);


//Lecture ligne par ligne
//echo fgets($fichier);

//La boucle pour

/*for ($i=0; $i <filesize("DG.TXT") ; $i++) { 
	//echo fgetc($fichier);
	echo fgets($fichier);
}*/

//Parcourir

/*while (!feof($fichier)) {
	echo fgetc($fichier);
}*/

//Sans des boucles

echo fread($fichier, filesize("DG.TXT"));




 ?>