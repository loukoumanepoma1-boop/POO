<?php 
$con = new PDO("mysql:host=localhost;dbname=poo;charset=utf8", "root", "");


if(isset($_POST['telephone']))
{
	 $req = $con->prepare("INSERT INTO wave VALUES (null,:telephone,:solde,:client)");
	 $req->bindParam(":telephone", $_POST['telephone']);
	 $req->bindParam(":solde", $_POST['solde']);
	 $req->bindParam(":client", $_POST['client']);
       $sol = $req->execute();
        if($sol==true)
        {
        	echo 'succes';
        }else{
        	echo 'echec';
        }
}

 ?>