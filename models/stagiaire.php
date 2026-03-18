<?php 
class stagiairemodel
{

// attributs
	public $matricule;
	public $nom;
	public $prenom;

	public $con;


// constructeur
	function __construct()
	{
		$this->con = new PDO("mysql:host=localhost;dbname=poo;charset=utf8", "root", "");
	}


	// methodes
	public function AjouterStagiaire()

	{

		// Vérifie si l’ID est déjà utilisé
    $check = $this->con->prepare("SELECT matricule FROM stagiaire WHERE matricule = :matricule");
    $check->bindParam(":matricule", $matricule);
    $check->execute();

    if ($check->rowCount() > 0) {
        $message = "❌ Cet identifiant existe déjà. Veuillez en choisir un autre.";}

        else{
    
		  $req = $this->con->prepare("
            INSERT INTO stagiaire VALUES (:matricule, :nom, :prenom)");
        $req->bindParam(":matricule", $this->matricule);
        $req->bindParam(":nom", $this->nom);
        $req->bindParam(":prenom", $this->prenom);
        $sol = $req->execute();
        return $sol;

	}
}


	public function ModifierStagiaire()
	{
		  $req = $this->con->prepare("
            UPDATE stagiaire SET nom=:nom, prenom=:prenom WHERE matricule=:matricule");
        $req->bindParam(":matricule", $this->matricule);
        $req->bindParam(":nom", $this->nom);
        $req->bindParam(":prenom", $this->prenom);
        $sol = $req->execute();
        return $sol;

	}


	public function SupprimerStagiaire()
	{
		  $req = $this->con->prepare("DELETE FROM stagiaire WHERE matricule=:matricule");
        $req->bindParam(":matricule", $this->matricule);
        $sol = $req->execute();
        return $sol;

	}


	public function RechercherStagiaire($rech)
	{
		  $req = $this->con->prepare("SELECT * FROM stagiaire WHERE matricule=:rech");
        $req->bindParam(":rech", $rech);
        $req->execute();
        $sol = $req->fetchAll();
        return $sol;

	}


	public function ListeStagiaire()
	{
		$req = $this->con->prepare("SELECT * FROM stagiaire");
        $req->execute();
        $resultat = $req->fetchAll();
        return $resultat;


	}









}
 ?>