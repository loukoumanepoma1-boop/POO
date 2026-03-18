<?php 
$con = new PDO("mysql:host=localhost;dbname=poo;charset=utf8", "root", "");

if(isset($_POST['cycle']))
{
	$out = '';
 $req = $con->prepare("SELECT * FROM filiere WHERE cycle=:cycle");
 $req->bindParam(":cycle", $_POST['cycle']);
        $req->execute();
        $sol = $req->fetchAll();
        if(!empty($sol)){
        	foreach ($sol as $key => $value) {
        		$out .= '<option>'.$value["libelle"].'</option>';
        	}
        }else{
        	$out = '<option>Aucune filiere</option>';
        }

        echo $out;
}
 ?>
