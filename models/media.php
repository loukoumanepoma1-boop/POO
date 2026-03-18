<?php 
class mediamodel
{
	public $id;
	public $nom;
	public $extension;
	public $taille;
	public $erreur;
	public $temporaire;

	public $con;



	 function __construct(){
	 	$this->con = new PDO("mysql:host=localhost;dbname=poo;charset=utf8", "root", "");
	 }



	 public function AjouterMedia()

	{

		 $req = $this->con->prepare("INSERT INTO media VALUES (null, :nom, :extension,:taille,:erreur,:temporaire)");
        $req->bindParam(":nom", $this->nom);
        $req->bindParam(":extension", $this->extension);
        $req->bindParam(":taille", $this->taille);
        $req->bindParam(":erreur", $this->erreur);
        $req->bindParam(":temporaire", $this->temporaire);
        $sol = $req->execute();
        return $sol;

	}


	public function ListeMedia()

	{

		 $req = $this->con->prepare("SELECT * FROM media");
        $req->execute();
        $sol = $req->fetchAll();
        return $sol;

	}

}

 ?>