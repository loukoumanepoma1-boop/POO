<?php
require 'models/media.php'; 
class media
{

public function enregistrement()
{

	$media = new mediamodel();

	// liste des media
	$sol =  $media->ListeMedia();


	if(isset($_POST['btn_ajouter']))
	{
       if(!empty($_FILES['sai_media']))
       {

       	$media->nom = $_FILES['sai_media']['name'];
		$media->extension = $_FILES['sai_media']['type'];
		$media->taille = $_FILES['sai_media']['size'];
		$media->erreur = $_FILES['sai_media']['error'];
		$media->temporaire = $_FILES['sai_media']['tmp_name'];

		 move_uploaded_file($media->temporaire, 'upload/'.$media->nom);

       }else{

       	$media->nom = 'vide';
		$media->extension = '';
		$media->taille = '';
		$media->erreur = '';
		$media->temporaire = '';

       }

      $res =  $media->AjouterMedia();

      if($res==true){
      	echo "Succes";
      }else{
      	echo 'Echec';
      }

	}


	include 'views/media/enregistrement-media.php';
}



}

 ?>