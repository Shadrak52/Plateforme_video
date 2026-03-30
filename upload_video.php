<?php

session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';


/*
|--------------------------------------------------------------------------
| Vérifier connexion utilisateur
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


$message = "";


/*
|--------------------------------------------------------------------------
| Traitement formulaire
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = mysqli_real_escape_string(
        $cnx,
        trim($_POST["title"] ?? "")
    );

    $description = mysqli_real_escape_string(
        $cnx,
        trim($_POST["description"] ?? "")
    );


    /*
    |--------------------------------------------------------------------------
    | Vérifier fichier
    |--------------------------------------------------------------------------
    */

    if (!empty($_FILES["video"]["name"])) {

        $file = $_FILES["video"];

        if ($file["error"] === 0) {

            $allowed_extensions = ["mp4", "webm", "ogg", "mov"];

            $extension = strtolower(
                pathinfo($file["name"], PATHINFO_EXTENSION)
            );


            if (in_array($extension, $allowed_extensions)) {

                /*
                |--------------------------------------------------------------------------
                | Renommer fichier
                |--------------------------------------------------------------------------
                */

                $filename = time() . "_" .
                    preg_replace("/\s+/", "_", $file["name"]);


                $upload_dir = "uploads/";

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }


                $destination = $upload_dir . $filename;


                /*
                |--------------------------------------------------------------------------
                | Upload fichier
                |--------------------------------------------------------------------------
                */

                if (move_uploaded_file($file["tmp_name"], $destination)) {

                    /*
                    |--------------------------------------------------------------------------
                    | Insertion base compatible ta table SQL
                    |--------------------------------------------------------------------------
                    */

                    $user_id = $_SESSION["user_id"];

                    $sql = "
                        INSERT INTO videos
                        (id_user, title, description, filename, status)
                        VALUES
                        (
                            '$user_id',
                            '$title',
                            '$description',
                            '$filename',
                            'uploaded'
                        )
                    ";


                    if (mysqli_query($cnx, $sql)) {

                        $message = "
                        <div class='alert alert-success'>
                        Vidéo uploadée avec succès
                        </div>";

                    } else {

                        $message = "
                        <div class='alert alert-danger'>
                        Erreur SQL :
                        " . mysqli_error($cnx) . "
                        </div>";

                    }

                } else {

                    $message = "
                    <div class='alert alert-danger'>
                    Impossible de déplacer le fichier
                    </div>";

                }

            } else {

                $message = "
                <div class='alert alert-warning'>
                Format autorisé : mp4 / webm / ogg / mov
                </div>";

            }

        } else {

            $message = "
            <div class='alert alert-danger'>
            Erreur upload fichier :
            " . $file["error"] . "
            </div>";

        }

    } else {

        $message = "
        <div class='alert alert-danger'>
        Aucun fichier sélectionné
        </div>";

    }
}

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Uploader une vidéo</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
rel="stylesheet">


<style>

body {
background:#f4f5f7;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
font-family:Segoe UI;
}

.upload-card {
width:500px;
padding:30px;
background:white;
border-radius:12px;
box-shadow:0px 4px 12px rgba(0,0,0,0.1);
border-top:5px solid #2980b9;
}

</style>

</head>

<body>


<div class="upload-card">

<h3 class="text-center mb-4">

Uploader une vidéo

</h3>


<?= $message ?>


<form method="POST"
enctype="multipart/form-data">

<input
type="text"
name="title"
class="form-control mb-3"
placeholder="Titre vidéo"
required
>


<textarea
name="description"
class="form-control mb-3"
placeholder="Description vidéo"
required
></textarea>


<input
type="file"
name="video"
class="form-control mb-3"
required
>


<button
class="btn btn-primary w-100">

Uploader

</button>

</form>


<div class="text-center mt-3">

<a href="index.php">

Retour accueil

</a>

</div>

</div>

</body>

</html>
