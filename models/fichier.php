<?php 
class fichiermodel
{
	public $id;
	public $file;
	public $type;


	public $con;



	 function __construct(){
	 	$this->con = new PDO("mysql:host=localhost;dbname=poo;charset=utf8", "root", "");
	 }



	 public function AjouterFichier()

	{

		 $req = $this->con->prepare("INSERT INTO fichier VALUES (null, :file, :type)");
        $req->bindParam(":file", $this->file);
        $req->bindParam(":type", $this->type);
        $sol = $req->execute();
        return $sol;

	}


	public function ListeFichier()

	{

		 $req = $this->con->prepare("SELECT * FROM fichier");
        $req->execute();
        $sol = $req->fetchAll();
        return $sol;

	}

}

 ?>