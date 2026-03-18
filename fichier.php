<?php 
$fichier=fopen("DG.TXT", "w");
$texte="Bonjour les enfants comment vous allez ? ";
fwrite($fichier, $texte);


 ?>