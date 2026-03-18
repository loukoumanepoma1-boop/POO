<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Test</title>
</head>
<body>

	Cycle : <select id="cycleid" name="sai_cycle">
		<option>-- Faites un choix ---</option>
	<option>BT</option>
	<option>BTS</option>
</select>

Filiere : <select id="filiereid" name="sai_filiere"></select>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="http://localhost/poo/assets/jquery-3.6.0.min.js"></script>

<script>
	// fonction simple
	function Affichage()
	{
var name = document.getElementById('nom').value;// var name = $('#nom').val();
var prename = document.getElementById('prenom').value;

alert(name + prename);
	}
	 async function Affichage1()
	{
var name = document.getElementById('nom').value;// var name = $('#nom').val();
var prename = document.getElementById('prenom').value;

alert(name + prename);
	}

	// fonction flechee
	const Affichage2 = () =>{

	}

	const Affichage3 = async() =>{

         // exemple de declaration de variable
		 a = document.getElementById('nom').value;
         
         // code pour appeler l'api
		 const response = await fetch('http://localhost/poo/ajax/data.php',
			                        {
			                        	method:'POST',
			                        	body : {}
			                        });
	    const data = await response.json();
	    alert(data);
		
	}
</script>

<script>
$(function() {

  $('#cycleid').change(function() {
    var valcycle = $('#cycleid').val();

    $.ajax({
      url: 'http://localhost/poo/ajax/data.php',
      method: 'POST',
      data: { cycle: valcycle },
      success: function(response) {
        $('#filiereid').html(response);
      }
    });
  });
});
</script>

</body>
</html>