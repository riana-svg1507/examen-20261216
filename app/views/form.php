<?php ob_start(); ?>
<h1>Formulaire d'insertion d'une intervention</h1>
<form method="get" action="/">
  <p><label>Tracteur<br><input name="tracteur" required autofocus></label></p>
  <p><label>chauffeur<br><input name="chauffeur" required autofocus></label></p>
  <p><label>Parcelle<br><input name="parcelle" required autofocus></label></p>
  <p><label>Date<br><input name="date" required autofocus></label></p>
  <p><label>Recette<br><input name="recette" required autofocus></label></p>
  <p><label>Gasoil<br><input name="gasoil" required autofocus></label></p>
  <button>Ajouter</button>
</form>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>d