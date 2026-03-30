<?php
  $cnx = mysqli_connect('localhost', 'root', '', 'gestionVideo');

  if (!$cnx) {
    die('Erreur de connexion:'. mysqli_connect_error());
  }
?>