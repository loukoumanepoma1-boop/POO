<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Genre</title>
</head>
<body>

<label>Sexe :</label><br>
<select id="sexe">
    <option >-- Choisissez --</option>
    <option value="Feminin">Feminin</option>
    <option value="Masculin">Masculin</option>
    <option value="Autre">Autre</option>
</select>

<br><br>

<label>Nom et prenom :</label><br>
<select id="nomid"></select>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function() {

  $('#sexe').change(function() {
    var valcycle = $('#sexe').val();

    $.ajax({
      url: 'http://localhost/poo/genre/data.php',
      method: 'POST',
      data: { sexe: valcycle },
      success: function(response) {
        $('#nomid').html(response);
      }
    });
  });
});
</script>

</body>
</html>