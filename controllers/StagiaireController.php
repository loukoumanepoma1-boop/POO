<?php
require 'models/stagiaire.php'; 
class stagiaire
{

public function enregistrement()
{

	$stagiaire = new stagiairemodel();

	// initialisation
	$matricule = '';
         $nom =  '';
         $prenom =  '';
      
      // bouton ajouter
$con = new PDO("mysql:host=localhost;dbname=poo;charset=utf8", "root", "");

	if(isset($_POST['btn_ajouter'])){

		// appel des attributs
		$stagiaire->matricule = $_POST['sai_matricule'];
		$stagiaire->nom = $_POST['sai_nom'];
		$stagiaire->prenom = $_POST['sai_prenom'];
		// appel de la methode
		$res = $stagiaire->AjouterStagiaire();
		if($res==true){
         echo '✅ Enregistrement effectué avec succès.';
		}else{
         echo '❌ Cet identifiant existe déjà. Veuillez en choisir un autre.';
		}
	}



	 // bouton modifier
	if(isset($_POST['btn_modifier'])){
		// appel des attributs
		$stagiaire->matricule = $_POST['sai_matricule'];
		$stagiaire->nom = $_POST['sai_nom'];
		$stagiaire->prenom = $_POST['sai_prenom'];
		// appel de la methode
		$res = $stagiaire->ModifierStagiaire();
		if($res==true){
         echo 'succes';
		}else{
         echo 'Echec';
		}
	}


	// bouton rechercher

	if(isset($_POST['btn_rechercher'])){
		// appel de la methode
		$res = $stagiaire->RechercherStagiaire($_POST['sai_rechercher']);
		if(!empty($res)){
         $matricule = $res[0]['matricule'];
         $nom = $res[0]['nom'];
         $prenom = $res[0]['prenom'];
		}else{
         echo 'Aucun resultat';
		}
	}

   // bouton supprimer
	if(isset($_POST['btn_supprimer'])){
		// appel de la methode
		$stagiaire->matricule = $_POST['sai_matricule'];
		$res = $stagiaire->SupprimerStagiaire();
		if($res==true){
         echo 'succes';
		}else{
         echo 'Echec';
		}
	}


include 'views/stagiaire/crud-stagiaire.php';
}


public function liste()
{

	$stagiaire = new stagiairemodel();

	// appel de la methode
		$resultat = $stagiaire->ListeStagiaire();





include 'views/stagiaire/liste-stagiaire.php';
}



}


 ?>