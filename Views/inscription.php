<?php
//Pour retourner l'erreur si il y en a.
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

//Connexion à la base de donnée
require_once("../Config/config.php");
require_once("../Class/etudiant.php");

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="inscription" content="page d'inscription pour la plateforme de vote d'IAM">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../Assets/Css/inscription.css">
    <title>Page d'inscription</title>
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

                    <?php 
                    if(isset($_SESSION['id_etudiant'])) { ?>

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
                        
                    <?php } ?>

                </ul>
            </div>

        </div>
    </nav>

    <div class="register-box">

        <form action="" method="post">
            <h2>Inscription</h2>

            <div class="input-box">
                <input type="text" name="nom" required>
                <label>Nom</label>
            </div>

            <div class="input-box">
                <input type="text" name="prenom" required>
                <label>Prénom</label>
            </div>

            <div class="input-box">
                <input type="email" name="email" required>
                <label>Email</label>
            </div>

            <div class="input-box">
                <input type="password" name="password" required>
                <label>Mot de passe</label>
            </div>

            <div class="input-box">
                <input type="password" name="confirm_password" required>
                <label>Confirmer le mot de passe</label>
            </div>

            <button type="submit">S'inscrire</button>

            <div class="login-link">
                <p>Vous avez déjà un compte ? <a href="connexion.php">Connexion</a></p>
            </div>


        </form>

        <?php

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nom'])) {
            $nom = htmlspecialchars(trim($_POST['nom']));
            $prenom = htmlspecialchars(trim($_POST['prenom']));
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $confirm_password = $_POST['confirm_password'];


            //Validation
            if (empty($nom) || empty($prenom) || empty($email) || empty($confirm_password)) {
                $_SESSION['error_message'] = "Le remplissage des tous les champs sont obligatoire.";
                header('location:inscription.php');
                exit();
            }


            // On hash le mot de passe et on verifie la taille
            $password = $_POST['password'];

            if (strlen($password) < 8) {
                $_SESSION['error_message'] = "Le mot de passe doit contenir au moins 8 caractères.";
                header('location:inscription.php');
                exit();
            }

            $password_hash = password_hash($password, PASSWORD_DEFAULT);


            //Verification de mot de passe 
            if ($confirm_password !== $password) {
                $_SESSION['error_message'] = "Les mots de passes ne correspondent pas.";
                header('location:inscription.php');
                exit();
            }


            //Verification email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['error_message'] = "Adresse mail invalide.";
                header('location:inscription.php');
                exit();
            }


            //Requete SQL d'insertion à la db
            $sql = "INSERT INTO `etudiants` (`nom`, `prenom`, `email`, `mot_de_passe`, `a_deja_vote`) VALUES (?, ?, ?, ?, ?)";
            $requete = $conn->prepare($sql);


            if (!$requete->execute([$nom, $prenom, $email, $password_hash, 0])) {

                $_SESSION['error_message'] = "Une erreur est survenue lors de la création du compte.";
                print_r($requete->errorInfo()); // Debug
                header('location:inscription.php');
                exit();
            } else {

                $_SESSION['succes_message'] = "Inscription reussie";
                header('Location: /App_Vote/Views/liste_des_candidats.php');
                exit();
            }
            // var_dump();
            // var_dump($sql);
            // var_dump($nom);
            // var_dump($prenom);
            // var_dump($_SERVER);
        }

        ?>

    </div>

    <!-- FOOTER -->
    <footer class="text-center mt-5 p-4">
        <p>© 2026 IAM - Plateforme de vote étudiant</p>
    </footer>

</body>

</html>