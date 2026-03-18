<?php
require 'models/fichier.php'; 
class fichier
{

public function enregistrement()
{

	$fichier = new fichiermodel();

	// liste des fichier
	$sol =  $fichier->ListeFichier();


	if(isset($_POST['btn_ajouter']))
	{
       if(!empty($_FILES['sai_fichier']))
       {

       	$fichier->file = file_get_contents($_FILES['sai_fichier']['tmp_name']);
		$fichier->type = $_FILES['sai_fichier']['type'];

       }else{

       	$fichier->file = '';
		$fichier->type = '';

       }

      $res =  $fichier->AjouterFichier();

      if($res==true){
      	echo "Succes";
      }else{
      	echo 'Echec';
      }

	}


	include 'views/fichier/enregistrement-fichier.php';
}



}

 ?>