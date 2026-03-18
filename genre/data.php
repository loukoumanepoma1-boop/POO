<?php 
$con = new PDO("mysql:host=localhost;dbname=poo;charset=utf8", "root", "");

if(isset($_POST['sexe']))
{
	$out = '';
 $req = $con->prepare("SELECT * FROM genre WHERE sexe=:sexe");
 $req->bindParam(":sexe", $_POST['sexe']);
        $req->execute();
        $sol = $req->fetchAll();
        if(!empty($sol)){
        	foreach ($sol as $key => $value) {
        		$out .= '<option>'.$value["nom_prenom"].'</option>';
        	}
        }else{
        	$out = '<option>Aucun nom_prenom  trouvé</option>';
        }

        echo $out;
}
 ?>
