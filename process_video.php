<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'config.php';

// Vérifier connexion
// if (!isset($_SESSION['user_id'])) {
//     header('Location: login.php');
//     exit();
// }

$message = "";

// Vérifier si ID vidéo présent
if (!isset($_GET['id_video'])) {
    die("Vidéo non trouvée.");
}

$id_video = intval($_GET['id_video']);

// Traitement formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $process_type = $_POST['process_type'];

    // Vérifier type valide
    $allowed = ['compression','resize','filter','watermark','cut'];

    if (in_array($process_type, $allowed)) {

        $sql = "INSERT INTO video_processing
                (id_video, process_type, status)
                VALUES ($id_video, '$process_type', 'pending')";

        if (mysqli_query($cnx, $sql)) {

            // Simulation traitement
            $process_id = mysqli_insert_id($cnx);

            mysqli_query($cnx,
                "UPDATE video_processing
                 SET status='running'
                 WHERE id_process=$process_id");

            sleep(2); // simulation

            mysqli_query($cnx,
                "UPDATE video_processing
                 SET status='done',
                 finished_at=NOW()
                 WHERE id_process=$process_id");

            $message = "<span style='color:green'>Traitement terminé avec succès.</span>";

        } else {

            $message = "Erreur SQL : " . mysqli_error($cnx);

        }

    } else {

        $message = "Type de traitement invalide.";

    }

}
?>

<!DOCTYPE html>
<html lang="fr">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Traitement vidéo</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f5f7;
font-family:Segoe UI;
}

.card{
max-width:500px;
margin:auto;
margin-top:80px;
padding:30px;
border-radius:12px;
border-top:5px solid #2980b9;
box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

.btn-primary{
background:#2980b9;
border:none;
}

.btn-primary:hover{
background:#1c5980;
}

</style>

</head>

<body>

<div class="card">

<h3 class="text-center mb-4">Traitement vidéo</h3>

<?php if($message) echo "<div class='mb-3 text-center'>$message</div>"; ?>

<form method="POST">

<label class="form-label">Choisir traitement</label>

<select name="process_type" class="form-control mb-3" required>

<option value="">-- sélectionner --</option>

<option value="compression">Compression vidéo</option>

<option value="resize">Redimensionnement</option>

<option value="filter">Filtre vidéo</option>

<option value="watermark">Ajouter watermark</option>

<option value="cut">Découpage vidéo</option>

</select>

<button class="btn btn-primary w-100">

Lancer traitement

</button>

</form>

<div class="text-center mt-3">

<a href="index.php">Retour accueil</a>

</div>

</div>

</body>
</html>
