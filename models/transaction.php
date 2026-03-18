<?php 
class transactionmodel
{

// attributs
	public $numero;
	public $date;
	public $heure;
	public $montant;
	public $expediteur;
	public $destinateur;
	public $type;
	public $etat;

	public $con;


// constructeur
	function __construct()
	{
		$this->con = new PDO("mysql:host=localhost;dbname=poo;charset=utf8", "root", "");
	}

	// methodes
	public function AjouterTransaction()

	{
    
	    $req = $this->con->prepare("INSERT INTO transaction VALUES (:numero, :date, :heure, :montant, :expediteur, :destinateur, :type, :etat)");
            
        $req->bindParam(":numero", $this->numero);
        $req->bindParam(":date", $this->date);
        $req->bindParam(":heure", $this->heure);
        $req->bindParam(":montant", $this->montant);
        $req->bindParam(":expediteur", $this->expediteur);
        $req->bindParam(":destinateur", $this->destinateur);
        $req->bindParam(":type", $this->type);
        $req->bindParam(":etat", $this->etat);
        $sol = $req->execute();
        return $sol;

	}


	//retrait compte
	public function RetraitCompte()

	{
    
	    $req = $this->con->prepare("UPDATE compte SET solde=solde-:montant where numero_compte:numero");
            
        $req->bindParam(":numero", $this->numero);
        $req->bindParam(":montant", $this->montant);
        $sol = $req->execute();
        return $sol;

	}



	//Depot
	public function DepotCompte()

	{
    
	    $req = $this->con->prepare("UPDATE compte set solde=solde+:montant where numero_compte:numero");
            
        $req->bindParam(":numero", $this->numero);
        $req->bindParam(":montant", $this->montant);
        $sol = $req->execute();
        return $sol;

	}

	//DepotRetrait
	public function DepotRetraitCompte($expediteur,$destinataire,$montant)

	{
		try {

			$this->con->beginTransaction();

			 $req = $this->con->prepare("UPDATE compte set solde=solde-:montant where numero_compte=:expediteur");
            
        $req->bindParam(":expediteur", $expediteur);
        $req->bindParam(":montant", $montant);
        $sol = $req->execute();

         $req = $this->con->prepare("UPDATE compte set solde=solde+:montant where numero_compte=:destinataire");
            
        $req->bindParam(":destinataire", $destinataire);
        $req->bindParam(":montant", $montant);
        $req->execute();


        $sol=$this->con->commit();
        return $sol;
        	
		} catch (Exception $e) {

			$sol=$this->con->rollBack();
			 return $sol;


			
		}
		
    
	}

	public function VerificationCompte($numero)
	{
		$req=$this->con->prepare("SELECT * from compte where numero_compte=:numero");
		 $req->bindParam(":numero", $numero);
		 $req->execute();
        $resultat = $req->fetchAll();
        return $resultat;	

	}

	public function VerificationTransaction($numero)
	{
		$req=$this->con->prepare("SELECT * from transaction where numero=:numero");
		 $req->bindParam(":numero", $numero);
		 $req->execute();
        $resultat = $req->fetchAll();
        return $resultat;	

	}



	public function ListeTransaction()
	{
		$req = $this->con->prepare("SELECT * FROM transaction");
        $req->execute();
        $resultat = $req->fetchAll();
        return $resultat;	
	}

	}

 ?>