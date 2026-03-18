<?php
if (isset($_POST['btn_ajouter'] )) {
    if (empty($_POST['date_debut']) || empty($_POST['date_fin'])) {
        echo "<p style='color:red;'>Erreur : dates invalides ou date de début supérieure à la date de fin.</p>";
    } else {
        $debut = DateTime::createFromFormat('Y-m-d', $_POST['date_debut']);
        $fin = DateTime::createFromFormat('Y-m-d', $_POST['date_fin']);
        if (!$debut || !$fin || $debut > $fin) {
            echo "<p style='color:red;'>Erreur : dates invalides ou date de début supérieure à la date de fin.</p>";
        } else {
            $interval = $debut->diff($fin);
            $annees = $interval->y;
            $mois = $interval->m;
            $jours = $interval->d;
            $semaines = intdiv($jours, 7);
            $jours_restant = $jours % 7;
            echo "Temps écoulé : $annees année(s), $mois mois, $semaines semaine(s), $jours_restant jour(s)<br><br>";
            $current = clone $debut;
            $joursListe = [];
            $nomsJours = [
                1 => 'Lundi',
                2 => 'Mardi',
                3 => 'Mercredi',
                4 => 'Jeudi',
                5 => 'Vendredi',
                6 => 'Samedi',
                7 => 'Dimanche',
            ];
            while ($current <= $fin) {
                $numJour = (int)$current->format('N');
                $nomJour = $nomsJours[$numJour];
                $joursListe[] = [
                    'nom' => $nomJour,
                    'jour' => $current->format('j'),
                    'mois' => $current->format('n'),
                    'annee' => $current->format('Y')
                ];
                $current->modify('+1 day');
            }
            echo "<table border='1' style='border-collapse: collapse;'>
                    <tr style='background-color: #f2f2f2;'>
                        <th style='padding: 8px;'>Nom du jour</th>
                        <th style='padding: 8px;'>N° jour</th>
                        <th style='padding: 8px;'>N° mois</th>
                        <th style='padding: 8px;'>N° année</th>
                    </tr>";
            foreach ($joursListe as $j) {
                echo "<tr>
                        <td style='padding: 8px;'>{$j['nom']}</td>
                        <td style='padding: 8px; text-align:center;'>{$j['jour']}</td>
                        <td style='padding: 8px; text-align:center;'>{$j['mois']}</td>
                        <td style='padding: 8px; text-align:center;'>{$j['annee']}</td>
                      </tr>";
            }
            echo "</table>";
        }
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Différence de dates</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        input[type="date"], input[type="submit"] { padding: 8px; margin: 5px; }
        input[type="submit"] { background: #007cba; color: white; border: none; cursor: pointer; }
        input[type="submit"]:hover { background: #005a87; }
    </style>
</head>
<body>
    <center>
    <h2>Calculer la différence entre deux dates</h2>
    <form action="" method="POST">
        Date début (YYYY-MM-DD) : <input type="date" name="date_debut" required><br><br>
        Date fin (YYYY-MM-DD) : <input type="date" name="date_fin" required><br><br>
        
        <button name="btn_ajouter">ajouter</button>
        </center>
    </form>
</body>
</html>