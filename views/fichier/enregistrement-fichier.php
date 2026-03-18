<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Media</title>
</head>
<body>
<center>
	<h1>Ajouter Fichier</h1>
	<form action="" method="POST" enctype="multipart/form-data">
		Media : <input type="file" name="sai_fichier">
		<button name="btn_ajouter">Ajouter</button>
	</form>
	<br><br>
	<h1>Liste des fichiers</h1>
	<?php if(!empty($sol)){ foreach ($sol as $key => $value) {
		 ?>

<?php if($value['type']=='image/jpeg'){ ?>
<img width="150" height="150" src="data:<?php echo $value['type']; ?>;base64,<?php echo base64_encode($value['file']); ?>">

<?php  } ?>


<?php if($value['type']=='application/pdf'){  ?>
<object width="150" height="150" data="data:<?php echo $value['type']; ?>;base64,<?php echo base64_encode($value['file']); ?>"></object>

<?php  } ?>


<?php  } }  ?>
</center>
</body>
</html>