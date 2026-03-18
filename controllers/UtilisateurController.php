<?php
session_start();
require 'models/utilisateur.php'; 
class utilisateur
{

public function connexion()
{

	$utilisateur = new utilisateurmodel();
	$message='';


	if(isset($_POST['btn_valider']))
	{
    
		$utilisateur->login = $_POST['sai_login'];
		$utilisateur->mdp = $_POST['sai_mdp'];

      $res = $utilisateur->ConnexionUtilisateur();

      if(!empty($res)){

      	$_SESSION['id'] = $res[0]['id'];
      	$_SESSION['nom'] = $res[0]['nom'];
      	$_SESSION['login'] = $res[0]['login'];
      	$_SESSION['mdp'] = $res[0]['mdp'];
      	$_SESSION['email'] = $res[0]['email'];
      	$_SESSION['role'] = $res[0]['role'];
      	$_SESSION['etat'] = $res[0]['etat'];

      	if($res[0]['etat']!=='Actif')
      	{
            $message = '<span style="color:red">Login et mot de passe incorrecte</span>';
      	}else{
            header('location:http://localhost/poo/search/utilisateur/menu');
      	}
      	
      }

	}


	include 'views/utilisateur/connexion-utilisateur.php';
}



public function menu()
{
// 1er niveau
if(isset($_POST['btn_deconnexion']))
{
	session_destroy();
	header('location:http://localhost/poo/search/utilisateur/connexion');
}

// 2 niveau
if(!isset($_SESSION['login']) and !isset($_SESSION['mdp']))
{
	session_destroy();
	header('location:http://localhost/poo/search/utilisateur/connexion');
}

// 3 niveau
if($_SESSION['role']=='Membre')
{
	?>
	<style>
		#modifier{display: none}
		#supprimer{display: none}
	</style>
	<?php
}

// 4
if($_SESSION['role']!='Administrateur' and $_SESSION['role']!='Membre')
{
	session_destroy();
	header('location:http://localhost/poo/search/utilisateur/connexion');
}


	include 'views/utilisateur/menu-utilisateur.php';
}

}

 ?>