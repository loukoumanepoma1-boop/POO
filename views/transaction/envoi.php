<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Transaction</title>
</head>
<body>
	<style>
		


body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.form-container {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 500px;
    height: 350px;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 5px;
}

input[type="text"] {
    width: 100%;
    padding: 8px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 4px;
}

button {
    width: 100%;
    padding: 10px;
    background-color:red;
    color: white;
    border: none;
    border-radius: 15px;
    cursor: pointer;
}

button:hover {
   
}

		
	</style>

	<center>
		<h1>Effectuer un transfert</h1>
		<form method="POST" action="">
			Expediteur: <input type="text" name="sai_expediteur" value="<?php echo $expediteur; ?>"><br><br>
			Destinateur: <input type="text" name="sai_destinateur" value="<?php echo $destinateur; ?>"><br><br>
			Montant: <input type="text" name="sai_montant" value="<?php echo $montant; ?>"><br><br>
			Code de  Confirmation: <input type="text" name="sai_code"><br><br>
			<button name="btn_envoyer">Envoyer</button><br><br>
			<button><a href="http://localhost/poo/search/transaction/liste">Historique des transactions</a></button>
		</form>
	</center>

</body>
</html>