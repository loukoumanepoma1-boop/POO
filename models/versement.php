<?php 
class versementmodel
{

	// attributs
	public $id;
	public $montant;
	public $date;
	public $stagiaire_id;

	public $con;

// Constructeur
	function __construct()
	{
		$this->con = new PDO("mysql:host=localhost;dbname=poo;charset=utf8","root","");
	}

	//methodes
	public function AjouterVersement()
	{

		// Vérifie si l'utilisateur existe
    $check = $this->con->prepare("SELECT matricule FROM stagiaire WHERE matricule = :stagiaire_id");
    $check->bindParam(":stagiaire_id", $this->stagiaire_id);
    $check->execute();

    if ($check->rowCount() == 0) {
        $message = "❌ ID utilisateur inexistant. Veuillez saisir un ID valide.";
    }

    else
    {



		$req = $this->con->prepare("INSERT INTO versement(montant,date,stagiaire_id) VALUES(:montant, :date, :stagiaire_id)");
			$req->bindParam(":montant", $this->montant);
			$req->bindParam(":date", $this->date);
			$req->bindParam(":stagiaire_id", $this->stagiaire_id);
			$sol = $req->execute();
			return $sol;

	}
}


	public function ModifierVersement()
	{
		$req = $this->con->prepare("UPDATE versement set  montant=:montant, date=:date where stagiaire_id=:stagiaire_id");
			$req->bindParam(":montant", $this->montant);
			$req->bindParam(":date", $this->date);
			$req->bindParam(":stagiaire_id", $this->stagiaire_id);
			$sol = $req->execute();
			return $sol;

	}

	public function SupprimerVersement()
	{
		$req = $this->con->prepare("DELETE FROM  versement where stagiaire_id=:stagiaire_id");
			$req->bindParam(":stagiaire_id", $this->stagiaire_id);
			$sol = $req->execute();
			return $sol;

	}

	public function RechercherVersement($rech)
	{
		  $req = $this->con->prepare("SELECT * FROM versement WHERE stagiaire_id=:rech");
        $req->bindParam(":rech", $rech);
        $req->execute();
        $sol = $req->fetchAll();
        return $sol;

	}

	public function ListeVersement()
	{
		  $req = $this->con->prepare("SELECT * FROM versement");
        $req->execute();
        $sol = $req->fetchAll();
        return $sol;

	}











}





 ?>