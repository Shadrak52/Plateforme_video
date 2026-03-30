<?php
session_start();
include 'config.php';

if (!isset($_GET['id_video'])) {
    die("Vidéo non trouvée.");
}

$id_video = intval($_GET['id_video']);

// Récupérer les infos de la vidéo + utilisateur
$sql = "SELECT v.*, u.username, u.avatar 
        FROM videos v
        LEFT JOIN users u ON v.id_user = u.id_user
        WHERE v.id_video = $id_video
        LIMIT 1";

$result = mysqli_query($cnx, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    die("Vidéo introuvable.");
}

$video = mysqli_fetch_assoc($result);

// Traitement formulaire commentaire
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['content'])) {
    if (!isset($_SESSION['user_id'])) {
        $message = "Vous devez être connecté pour commenter.";
    } else {
        $content = mysqli_real_escape_string($cnx, $_POST['content']);
        mysqli_query($cnx, "INSERT INTO comments (id_video, id_user, content) 
                            VALUES ({$_SESSION['user_id']}, {$video['id_user']}, '$content')");
        $message = "Commentaire ajouté !";
        header("Refresh:0"); // reload pour voir le commentaire
    }
}

// Récupérer commentaires
$comments_res = mysqli_query($cnx, "SELECT c.*, u.username, u.avatar 
                                    FROM comments c
                                    JOIN users u ON c.id_user = u.id_user
                                    WHERE c.id_video = $id_video
                                    ORDER BY c.created_at DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Détails vidéo</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f4f5f7; font-family:Segoe UI; }
.card { max-width:800px; margin:auto; margin-top:50px; padding:30px; border-radius:12px; border-top:5px solid #2980b9; box-shadow:0 4px 12px rgba(0,0,0,0.1); background:#fff; }
.video-player { width:100%; height:auto; margin-bottom:20px; }
.comment { margin-bottom:15px; }
.comment-avatar { width:40px; height:40px; border-radius:50%; object-fit:cover; margin-right:10px; }
.comment-box { display:flex; align-items:flex-start; }
.btn-primary { background:#2980b9; border:none; }
.btn-primary:hover { background:#1c5980; }
.message { color:#e74c3c; margin-bottom:10px; text-align:center; }
</style>
</head>
<body>

<div class="card">
    <h2 class="mb-3"><?= htmlspecialchars($video['title']) ?></h2>
    <div class="d-flex align-items-center mb-3">
        <?php if($video['avatar']): ?>
            <img src="<?= $video['avatar'] ?>" alt="Avatar" style="width:50px;height:50px;border-radius:50%;object-fit:cover;margin-right:10px;">
        <?php endif; ?>
        <strong><?= htmlspecialchars($video['username']) ?></strong>
        <span class="ms-auto text-muted"><?= date('d/m/Y H:i', strtotime($video['created_at'])) ?></span>
    </div>

    <video class="video-player" controls>
        <source src="uploads/<?= $video['filename'] ?>" type="video/mp4">
        Votre navigateur ne supporte pas la lecture vidéo.
    </video>

    <p><?= nl2br(htmlspecialchars($video['description'])) ?></p>

    <hr>

    <h4>Commentaires</h4>
    <?php if($message) echo "<div class='message'>$message</div>"; ?>

    <?php if(isset($_SESSION['user_id'])): ?>
        <form method="POST" class="mb-4">
            <textarea name="content" class="form-control mb-2" rows="2" placeholder="Ajouter un commentaire" required></textarea>
            <button class="btn btn-primary w-100">Commenter</button>
        </form>
    <?php else: ?>
        <p class="text-muted">Connectez-vous pour commenter.</p>
    <?php endif; ?>

    <?php while($comment = mysqli_fetch_assoc($comments_res)): ?>
        <div class="comment-box comment">
            <?php if($comment['avatar']): ?>
                <img src="<?= $comment['avatar'] ?>" class="comment-avatar">
            <?php endif; ?>
            <div>
                <strong><?= htmlspecialchars($comment['username']) ?></strong>
                <span class="text-muted ms-2"><?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?></span>
                <p><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
            </div>
        </div>
    <?php endwhile; ?>

    <div class="text-center mt-3"><a href="index.php">Retour à l'accueil</a></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
