<?php
//Pour retourner l'erreur si il y en a.
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once("../Config/config.php");
require_once("../Class/candidat.php");

// Sécurité : utilisateur connecté
if (!isset($_SESSION['id_etudiant'])) {
    header("Location: connexion.php");
    exit();
}
// Récupèration de l'id
$id_etudiant = $_SESSION['id_etudiant'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['photo'])) {
    $programme = $_POST['programme'];

    // Verification du fichier image
    $file = $_FILES['photo'];
    $fileName = $file['name'];
    $fileTmp = $file['tmp_name'];
    $fileSize = $file['size'];

    // Déclaration et vérification du type 
    $allowed = ['jpg', 'jpeg', 'png'];
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        die("Format non autorisé");
    }

    // Vérification de la taille
    if ($fileSize > 2 * 1024 * 1024) {
        die("Fichier trop lourd (max 2MB)");
    }

    // Nom unique
    $newName = uniqid() . "." . $ext;
    $uploadPath = "../Uploads/" . $newName;

    //Vérification Upload
    if (!move_uploaded_file($fileTmp, $uploadPath)) {
    die("Erreur lors de l'upload");
}

    // Validation
    if (empty($programme) || $file['error'] !== 0) {
        $_SESSION['error_message'] = "Le remplissage des tous les champs sont obligatoire.";
        header('location:candidature.php');
        exit();
    }

    // Sécurité contre double candidature
    $check = $conn->prepare("SELECT * FROM candidats WHERE id_candidat = ?");
    $check->execute([$id_etudiant]);

    if ($check->rowCount() > 0) {
        $_SESSION['error_message'] = "Vous êtes déjà candidat.";
        header('location:liste_des_candidats.php');
        exit();
    }

    // Requête d'insertion à la bd
    $sql = "INSERT INTO candidats (`id_candidat`,`photo_url`, `programme`) VALUES (?, ?, ?)";
    $requete = $conn->prepare($sql);

    if (!$requete->execute([$id_etudiant, $newName, $programme])) {

        $_SESSION['error_message'] = "Une erreur est survenue lors de l'envoie de votre candidature";
        print_r($requete->errorInfo()); // Debug
        header('location:inscription.php');
        exit();
    } else {
        $_SESSION['succes_message'] = "Candidature reussie";
        header('Location: /App_Vote/Views/liste_des_candidats.php');
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">
    <meta name="Candidature" content="page de candidature pour la plateforme de vote d'IAM">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../Assets/Css/candidature.css">

    <title>Page de candidature</title>
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container">

            <a class="navbar-brand" href="../accueil.php">
                <img src="../Assets/img/logo-IAM.png" width="60">
            </a>

            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav">

                    <li class="nav-item">
                        <a class="nav-link" href="../Views/connexion.php">Connexion</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../Views/inscription.php">Inscription</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../Views/candidature.php">Candidater</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../Views/liste_des_candidats.php">Liste</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="../Views/resultat.php">Resultat</a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-danger ms-3" href="../Features/deconnexion.php">Déconnexion</a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    <div class="container candidature-container">

        <form action="" method="post" enctype="multipart/form-data" class="candidature-box">

            <h2>Devenir candidat</h2>

            <div class="input-box">
                <input type="file" name="photo" required>
            </div>

            <div class="input-box">
                <textarea name="programme" required></textarea>
                <label>Votre programme</label>
            </div>

            <button type="submit">Soumettre ma candidature</button>

        </form>

    </div>

    <!-- FOOTER -->
    <footer class="text-center mt-5 p-4">
        <p>© 2026 IAM - Plateforme de vote étudiant</p>
    </footer>

</body>

</html>