<?php 
date_default_timezone_set('Africa/Abidjan');

//afficher une date

//echo date('d/n/Y');

//afficher une heure

//echo date('H:i:s');

//difference de deux date(une fois on vois new ce que c'est une class)
$date1 = new DateTime('2024-12-31');
$date2 = new DateTime('2025-05-02');

// pour faire la difference
$difference = $date1->diff($date2);
//echo $difference->days;

// pour gerer le format
echo $difference->format('%m mois et %d jours et %y');



 ?>

                 // exercice

 // faire la difference de deux dates qui  affiches le temps ecoulé en annee, mois,semaine,jours(on fait input) puis afficher touts les jours(nom_sjour, n°_jours, n°_mois, n°_annee) de la date debut a la date fin