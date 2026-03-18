<?php 
require 'controllers/StagiaireController.php';
require 'controllers/VersementController.php';
require 'controllers/MediaController.php';
require 'controllers/FichierController.php';
require 'controllers/UtilisateurController.php';
require 'controllers/PaiementController.php';

if(isset($_GET['c']) and isset($_GET['a']))
{

$controller = $_GET['c'];
$action = $_GET['a'];


if(class_exists($controller) and method_exists($controller, $action))
{
	$ekra = new $controller();
	$ekra->$action();
}else{
	echo '404';
}


}else{
	echo '504';
}




 ?>