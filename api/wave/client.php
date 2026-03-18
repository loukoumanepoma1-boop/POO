<?php 
$con = new PDO("mysql:host=localhost;dbname=poo;charset=utf8", "root", "");


if(isset($_GET['telephone']))
{
	 $req = $con->prepare("SELECT * FROM wave WHERE telephone=:telephone");
	 $req->bindParam(":telephone", $_GET['telephone']);
        $req->execute();
        $sol = $req->fetchAll();
        if(!empty($sol))
        {
        	echo 'Bienvenue '.$sol[0]['client'].' votre solde est de '.$sol[0]['solde'];
        }else{
        	echo 'ce client est faux';
        }
}

 ?>