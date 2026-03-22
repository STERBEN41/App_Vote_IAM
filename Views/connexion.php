<?php
//Pour retourner l'erreur si il y en a.
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
// var_dump($_SESSION);

//Connexion à la base de donnée
require_once("../Config/config.php");

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="Page de connexion" content="Page de connexion pour la plateforme de vote d'IAM">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../Assets/Css/connexion.css">
    <title>Page de connexion</title>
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

    <div class="container">

        <div class="login-box">

            <form action="" method="post">
                <h2>Connexion</h2>

                <div class="input-box">
                    <input type="email" name="email" required>
                    <label>Email</label>
                </div>

                <div class="input-box">
                    <input type="password" name="password" required>
                    <label>Mot de passe</label>
                </div>

                <div class="remember-forgot">
                    <label><input type="checkbox" name="remember">Se souvenir de moi</label>
                    <a href="">Mot de passe oublier ?</a>
                </div>

                <button type="submit">Connexion</button>

                <div class="register-link">
                    <p>Vous n'avez pas de compte ? <a href="inscription.php">S'inscrire</a></p>
                </div>

            </form>

        </div>

    </div>

    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'];
        $remember = isset($_POST['remember']);


        //Validation
    
        if (empty($email) || empty($password)) {
            $_SESSION['error_message'] = "Veuillez remplire tous les champs obligatoir";
            header('location:connexion.php');
            exit();
        }

        //Requette SQL de connextion à la bd
    
        $sql = "SELECT * FROM etudiants WHERE email = ?";
        $requete = $conn->prepare($sql);
        $requete->execute([$email]);
        $user = $requete->fetch();

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            $_SESSION['id_etudiant'] = $user['id_etudiant'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['prenom'] = $user['prenom'];
            $_SESSION['User_name'] = $user['nom'] . ' ' . $user['prenom'];

            if ($remember) {
                $token = bin2hex(random_bytes(32));

            }

            $_SESSION['succes_message'] = "connexion reussie.";
            header('Location: ../Views/liste_des_candidats.php');
            exit();
        } else {
            $_SESSION['error_message'] = "Email ou mot de passe incorrecte.";
            header('Location: ../Views/connexion.php');
            exit();
        }

    }

    ?>

    <!-- FOOTER -->
    <footer class="text-center mt-5 p-4">
        <p>© 2026 IAM - Plateforme de vote étudiant</p>
    </footer>

</body>

</html>