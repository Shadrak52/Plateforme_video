<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';

// Vérifier connexion utilisateur
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Récupération vidéos + infos utilisateur
$sql = "
    SELECT v.*, u.username, u.avatar
    FROM videos v
    LEFT JOIN users u ON v.id_user = u.id_user
    ORDER BY v.created_at DESC
";

$result = mysqli_query($cnx, $sql);

if (!$result) {
    die("Erreur SQL : " . mysqli_error($cnx));
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Liste des vidéos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background-color: #f4f5f7;
    font-family: 'Segoe UI', sans-serif;
    padding-top: 70px;
}
.navbar {
    background-color: #2980b9;
}
.video-card {
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 20px;
    border-top: 5px solid #2980b9;
    box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
}
.video-player {
    width: 100%;
    border-radius: 8px;
}
.avatar {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 10px;
}
.video-meta {
    font-size: 0.9rem;
    color: #555;
}
.download-btn {
    margin-top: 8px;
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top p-3">
<div class="container">
    <a class="navbar-brand text-white">VideoApp</a>
    <div>
        <a href="upload_video.php" class="btn btn-info">Uploader une vidéo</a>
        <a href="video_list.php" class="btn btn-primary">Voir toutes les vidéos</a>
        <a href="logout.php" class="btn btn-warning">Déconnexion</a>
    </div>
</div>
</nav>


<div class="container mt-4">

<?php if (mysqli_num_rows($result) > 0): ?>

    <?php while ($video = mysqli_fetch_assoc($result)): ?>

        <?php
        // Gestion sécurisée de l'avatar
        $avatarPath = !empty($video['avatar']) && file_exists("avatars/".$video['avatar']) 
            ? "avatars/".$video['avatar'] 
            : "avatars/default.png";

        // Sécurisation nom de fichier vidéo
        $videoFile = file_exists("uploads/".basename($video['filename'])) 
            ? "uploads/".basename($video['filename']) 
            : "";
        ?>

        <div class="video-card">

            <div class="d-flex align-items-center mb-2">
                <img src="<?= htmlspecialchars($avatarPath) ?>" class="avatar">
                <strong><?= htmlspecialchars($video['username'] ?? 'Utilisateur') ?></strong>
            </div>

            <h5><?= htmlspecialchars($video['title']) ?></h5>

            <?php if ($videoFile): ?>
            <video class="video-player" controls>
                <source src="<?= htmlspecialchars($videoFile) ?>" type="video/mp4">
                Votre navigateur ne supporte pas la vidéo.
            </video>

            <!-- Bouton Télécharger -->
            <a href="<?= htmlspecialchars($videoFile) ?>" download class="btn btn-success download-btn">
                Télécharger la vidéo
            </a>

            <?php else: ?>
                <p class="text-danger">Fichier vidéo introuvable.</p>
            <?php endif; ?>

            <p><?= nl2br(htmlspecialchars($video['description'])) ?></p>

            <div class="video-meta">
                Vues : <?= (int)$video['views'] ?> | Publié le : <?= date("d/m/Y H:i", strtotime($video['created_at'])) ?>
            </div>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="text-center">
        Aucune vidéo disponible.
        <br>
        <a href="upload_video.php">Uploader une vidéo</a>
    </div>

<?php endif; ?>

</div>

</body>
</html>
