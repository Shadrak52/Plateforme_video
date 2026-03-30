<?php
include 'config.php';
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($cnx, $_POST['username']);
    $email = mysqli_real_escape_string($cnx, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($cnx, "SELECT * FROM users WHERE email='$email'");
    
    if(mysqli_num_rows($check) > 0){
        $message = "Cet email est déjà utilisé !";
    } else {
        mysqli_query($cnx, "INSERT INTO users (username,email,password) VALUES ('$username','$email','$password')");
        $message = "Inscription réussie ! <a href='login.php'>Connectez-vous</a>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inscription</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background-color: #f4f5f7;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .card {
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        background-color: #ffffff;
        width: 100%;
        max-width: 400px;
        border-top: 5px solid #2980b9; /* même couleur que le bouton */
    }
    .card h2 {
        text-align: center;
        margin-bottom: 1.5rem;
        color: #2c3e50;
    }
    .form-control:focus {
        border-color: #2980b9;
        box-shadow: 0 0 5px rgba(41,128,185,0.3);
    }
    .btn-primary {
        background-color: #2980b9; /* bleu pro */
        border: none;
        transition: background-color 0.3s;
    }
    .btn-primary:hover {
        background-color: #1c5980; /* bleu foncé au hover */
    }
    .message {
        text-align: center;
        margin-bottom: 1rem;
        color: #e74c3c;
    }
    a {
        color: #2980b9;
        text-decoration: none;
    }
    a:hover {
        color: #1c5980;
    }
</style>
</head>
<body>

<div class="card">
    <h2>Inscription</h2>
    <?php if($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nom d'utilisateur</label>
            <input type="text" name="username" class="form-control" required placeholder="Votre nom">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required placeholder="exemple@mail.com">
        </div>
        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" required placeholder="********">
        </div>
        <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
    </form>
    <p class="mt-3 text-center">Déjà un compte ? <a href="login.php">Connectez-vous</a></p>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
