<?php 
class utilisateurmodel
{
	public $id;
	public $nom;
	public $login;
	public $mdp;
	public $email;
	public $role;
	public $etat;

	public $con;

	 function __construct(){
	 	$this->con = new PDO("mysql:host=localhost;dbname=poo;charset=utf8", "root", "");
	 }



	 public function Ajouterutilisateur()

	{

		 $req = $this->con->prepare("INSERT INTO utilisateur VALUES (null, :nom, :login,:mdp,:email,:role,:etat)");
        $req->bindParam(":nom", $this->nom);
        $req->bindParam(":login", $this->login);
        $req->bindParam(":mdp", $this->mdp);
        $req->bindParam(":email", $this->email);
        $req->bindParam(":role", $this->role);
        $req->bindParam(":etat", $this->etat);
        $sol = $req->execute();
        return $sol;

	}


	public function Listeutilisateur()

	{

		 $req = $this->con->prepare("SELECT * FROM utilisateur");
        $req->execute();
        $sol = $req->fetchAll();
        return $sol;

	}


	public function ConnexionUtilisateur()

	{

		 $req = $this->con->prepare("SELECT * FROM utilisateur WHERE login=:login AND mdp=:mdp");
		 $req->bindParam(":login", $this->login);
        $req->bindParam(":mdp", $this->mdp);
        $req->execute();
        $sol = $req->fetchAll();
        return $sol;

	}

}

 ?>