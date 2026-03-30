# Gestion de Vidéo PHP

Un projet PHP/MySQL pour gérer des vidéos : upload, affichage, commentaires, et traitement vidéo.

---

## 🛠️ Technologies utilisées

- PHP 8+  
- MySQL / MariaDB  
- Bootstrap 5 pour le design  
- WAMP (Windows) ou tout serveur local équivalent

---

## 📂 Structure du projet


/gestionVideo
│
├─ index.php # Page d'accueil, liste des vidéos
├─ login.php # Connexion utilisateur
├─ register.php # Inscription utilisateur
├─ upload_video.php # Upload de nouvelles vidéos
├─ video_detail.php # Détails et lecture d'une vidéo + commentaires
├─ process_video.php # Traitement vidéo (compression, resize, etc.)
├─ config.php # Connexion à la base MySQL
├─ uploads/ # Dossier où les vidéos sont stockées
├─ README.md # Documentation du projet
└─ fichier.sql # Script SQL pour créer la base et les tables


---

## 🗄️ Base de données

Le fichier `fichier.sql` contient toutes les tables nécessaires :

- `users` : utilisateurs (admin/user, avatar, email, mot de passe hashé)  
- `videos` : informations sur les vidéos uploadées  
- `video_processing` : enregistrement des traitements vidéo  
- `comments` : commentaires liés aux vidéos  
- `tags` + `video_tags` : gestion des tags de vidéos

---

## ⚙️ Fonctionnalités

1. **Gestion utilisateur**  
   - Inscription (`register.php`) avec mot de passe hashé  
   - Connexion (`login.php`) avec session PHP  

2. **Upload vidéo**  
   - Upload sécurisé via `upload_video.php`  
   - Vérification du format (`mp4, webm, ogg, mov`)  
   - Stockage dans le dossier `uploads/`  

3. **Affichage vidéo**  
   - Liste des vidéos sur `index.php`  
   - Détails et lecture sur `video_detail.php`  
   - Affichage auteur + avatar + date + description  

4. **Commentaires**  
   - Ajout et affichage de commentaires sur chaque vidéo  
   - Gestion des avatars utilisateurs  

5. **Traitement vidéo** (`process_video.php`)  
   - Simulation de traitements : compression, resize, filtre, watermark, découpage  
   - Historique des traitements dans la table `video_processing`  

---

## 🏃‍♂️ Installation

1. Installer WAMP / XAMPP / MAMP  
2. Copier le dossier `gestionVideo` dans `www` ou `htdocs`  
3. Importer `fichier.sql` dans MySQL  
4. Configurer `config.php` avec tes identifiants MySQL  
5. Accéder au projet via :  http://localhost/gestionVideo/index.php


---

## 💡 Améliorations possibles

- Traitement réel vidéo avec **FFmpeg**  
- Système de likes/dislikes pour les vidéos  
- Pagination et recherche par titre ou tags  
- Notifications pour les nouveaux commentaires  

---

## 📌 Notes

- Tous les mots de passe sont hashés avec `password_hash()`  
- Les utilisateurs non connectés ne peuvent pas uploader ni commenter  
- Le style est basé sur **Bootstrap 5** avec des couleurs sobres et professionnelles


---

## 🗄 Base de données

### Diagramme simplifié

users
├─ id_user
├─ username
├─ email
├─ password
└─ avatar

videos
├─ id_video
├─ id_user → users.id_user
├─ title
├─ description
└─ filename

video_processing
├─ id_process
├─ id_video → videos.id_video
├─ process_type
└─ status

comments
├─ id_comment
├─ id_video → videos.id_video
├─ id_user → users.id_user
└─ content



> Toutes les tables sont créées dans `fichier.sql`.

---

## 📸 Aperçus (fictifs)

**Page d’accueil – Liste vidéos :**

![Index Page](./screenshots/index.png)

**Détails vidéo + lecteur et commentaires :**

![Video Detail](./screenshots/video_detail.png)

**Upload vidéo :**

![Upload](./screenshots/upload.png)

**Traitement vidéo simulé :**

![Process Video](./screenshots/process.png)

> Remplace ces images par tes captures réelles après tests.

---

## ⚙️ Fonctionnalités

1. **Gestion utilisateur**
   - Inscription (`register.php`) + hashage mot de passe
   - Connexion (`login.php`) + sessions

2. **Upload vidéo**
   - Formats : mp4, webm, ogg, mov
   - Stockage dans `uploads/`
   - Messages d’erreur si format invalide

3. **Lecture vidéo**
   - Page `video_detail.php`
   - Auteur, avatar, date, description
   - Commentaires

4. **Commentaires**
   - Ajouter pour utilisateurs connectés
   - Affichage avec avatar et date

5. **Traitement vidéo**
   - `process_video.php`  
   - Types : compression, resize, filter, watermark, cut
   - Simulation → status : pending → running → done

---

## 🏃‍♂️ Installation

1. Installer WAMP / XAMPP / MAMP
2. Copier `gestionVideo` dans `www` ou `htdocs`
3. Importer `fichier.sql` dans MySQL
4. Configurer `config.php` :

```php
<?php
$cnx = mysqli_connect('localhost','root','','gestionVideo');
if(!$cnx) die("Erreur de connexion : ".mysqli_connect_error());
?>



