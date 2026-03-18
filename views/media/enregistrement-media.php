<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Media</title>
</head>
<body>
<center>
	<h1>Ajouter Media</h1>
	<form action="" method="POST" enctype="multipart/form-data">
		Media : <input type="file" name="sai_media">
		<button name="btn_ajouter">Ajouter</button>
	</form>
	<br><br>
	<h1>Liste des media</h1>
	<?php if(!empty($sol)){ foreach ($sol as $key => $value) {
		 ?>

<?php if($value['extension']=='image/jpeg'){ ?>
<img width="150" height="150" src="http://localhost/poo/upload/<?php echo $value['nom']; ?>">

<?php  } ?>


<?php if($value['extension']=='application/pdf'){  ?>
<object width="150" height="150" data="http://localhost/poo/upload/<?php echo $value['nom']; ?>"></object>

<?php  } ?>


<?php  } }  ?>
</center>
</body>
</html>