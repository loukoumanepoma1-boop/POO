<?php
require 'models/transaction.php'; 
class transaction
{

public function envoyer()
{

	$transaction = new transactionmodel();

	// initialisation
	     $expediteur = '';
         $destinateur =  '';
         $montant =  '';
      
      // bouton ajouter
	if(isset($_POST['btn_envoyer'])){

		//Verification des comptes

		$VerificationExpediteur=$transaction->VerificationCompte($_POST['sai_expediteur']);
		if(!empty($VerificationExpediteur)){


		$VerificationDestinataire=$transaction->VerificationCompte($_POST['sai_destinateur']);
		if(!empty($VerificationDestinataire)){

			//Verification solde
			if($VerificationExpediteur[0]['solde']>$_POST['sai_montant']){
				//Verifiaction Transaction
				$VerificationTransaction=$transaction->VerificationTransaction($_POST['sai_code']);
				if(!empty($VerificationTransaction)){
                     echo "Cette transaction existe deja";
				}else{
					//Ajout transaction
				$transaction->numero=$_POST['sai_code'];
				$transaction->date=date("Y-m-d");
				$transaction->heure=date("H:i:s");
				$transaction->montant=$_POST['sai_montant'];
				$transaction->expediteur=$_POST['sai_expediteur'];
				$transaction->destinateur=$_POST['sai_destinateur'];
				$transaction->type="Transfert";
				$transaction->etat="Succes";
				$sol=$transaction->AjouterTransaction();

				if($sol==true){
					$reponse=$transaction->DepotRetraitCompte($_POST['sai_expediteur'],$_POST['sai_destinateur'],$_POST['sai_montant']);

					if($reponse==true){
						echo "Transfert reussi";
					}else{
						echo "Transfert echoué";
					}


				}else{
					echo "Echec de la transaction";
				}
				}
				



			}else{
				echo "Solde insuffisant";
			}

			

		}else{
			echo "Destinateur n existe pas";
		}

		}else{
			echo "Expediteur n existe pas";
		}



		

	}



include 'views/transaction/envoi.php';
}


public function liste()
{

	$transaction = new transactionmodel();

	// appel de la methode
		$resultat = $transaction->ListeTransaction();

include 'views/transaction/historique-transaction.php';
}



}


 ?>