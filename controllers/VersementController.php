<?php
require 'models/versement.php'; 
class versement
{

public function enregistrement()
{

	$versement = new versementmodel();

	// initialisation
	$id='';
	$montant = '';
         $date =  '';
         $stagiaire_id =  '';
      
      // bouton ajouter


	if(isset($_POST['btn_ajouter'])){
		
		// appel des attributs
		$versement->montant = $_POST['sai_montant'];
		$versement->date = $_POST['sai_date'];
		$versement->stagiaire_id = $_POST['sai_stagiaire_id'];
		// appel de la methode
		$res = $versement->AjouterVersement();
		if($res==true){
         echo '✅ Versement effectué avec succès.';
		}else{
         echo '
         ❌ ID utilisateur inexistant. Veuillez saisir un ID valide.';
		}
	}




	 // bouton modifier
	if(isset($_POST['btn_modifier'])){
		// appel des attributs
		$versement->montant = $_POST['sai_montant'];
		$stagiaire->date = $_POST['sai_date'];
		$stagiaire->stagiaire_id = $_POST['sai_stagiaire_id'];
		// appel de la methode
		$res = $versement->ModifierVersement();
		if($res==true){
         echo 'succes';
		}else{
         echo 'Echec';
		}
	}


	// bouton rechercher

	if(isset($_POST['btn_rechercher'])){
		// appel de la methode
		$res = $versement->RechercherVersement($_POST['sai_rechercher']);
		if(!empty($res)){
         $montant = $res[0]['montant'];
         $date = $res[0]['date'];
         $stagiaire_id = $res[0]['stagiaire_id'];
		}else{
         echo 'Aucun resultat';
		}
	}

   // bouton supprimer
	if(isset($_POST['btn_supprimer'])){
		// appel de la methode
		$versement->montant = $_POST['sai_montant'];
		$res = $versement->SupprimerVersement();
		if($res==true){
         echo 'succes';

		}else{
         echo 'Echec';
		}
	}


include 'views/versement/Formulaire-versement.php';
}


public function liste()
{

	$versement = new versementmodel();

	// appel de la methode
		$resultat = $versement->ListeVersement();


include 'views/versement/liste-versement.php';
}



}


 ?>