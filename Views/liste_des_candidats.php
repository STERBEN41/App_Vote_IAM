<?php
//Pour retourner l'erreur si il y en a.
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
// var_dump($_SESSION);

//Connexion à la base de donnée
require_once("../Config/config.php");
require_once("../Class/etudiant.php");
require_once("../Class/candidat.php");


//Redirection vers la page de connexion si l'user ne l'est pas.
if (!isset($_SESSION['id_etudiant'])) {
    $_SESSION['error_message'] = "Veuillez vous connecté.";
    header('location:connexion.php');
    exit();
}

// Récupèration de l'id
$id_etudiant = $_SESSION['id_etudiant'];
$id_candidat = $_POST['id_candidat'] ?? null;


// Requete SQL pour recuperer les candidats et leurs infos dans la bd 
$sql = "SELECT e.id_etudiant, e.nom, e.prenom, e.email, e.mot_de_passe, c.photo_url, c.programme
        FROM candidats c
        JOIN etudiants e ON c.id_candidat = e.id_etudiant";
$requete = $conn->query($sql);

//var_dump($requete);
// Creation et instanciation de la variables contenant la liste de candidat
$listeCandidats = [];
while ($row = $requete->fetch()) {
    $listeCandidats[] = new Candidat(
        $row['id_etudiant'],
        $row['nom'],
        $row['prenom'],
        $row['email'],
        $row['mot_de_passe'],
        $row['photo_url'],
        $row['programme']
    );
}
//var_dump($listeCandidats);


//On verifie si l'user à déjà voter
$stmt = $conn->prepare("SELECT a_deja_vote FROM etudiants WHERE id_etudiant = ?");
$stmt->execute([$_SESSION['id_etudiant']]);
$DejaVote = $stmt->fetchColumn();
if ($DejaVote == 1) {
    $_SESSION['error_message'] = "Vous avez déjà voté.";
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../Assets/Css/liste.css">
    <meta name="Accueil" content="Page d'accueil pour la plateforme de vote d'IAM">
    <title>Page de liste</title>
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


    <h2>Bienvenue <?= $_SESSION['User_name'] ?></h2>


    <div class="candidat-card">

        <?php foreach ($listeCandidats as $c) { ?>

            <div class="card candidat-item" style="width: 18rem;">
                <img src="../Uploads/<?= htmlspecialchars($c->getPhoto()); ?>" class="card-img-top">

                <div class="card-body">
                    <h3><?= htmlspecialchars($c->getPrenom() . " " . $c->getNom()); ?></h3>
                    <p><?= nl2br(htmlspecialchars($c->getProgramme())); ?></p>
                    <!-- Vérification d'unicité du vote -->
                    <?php if (!$DejaVote) {
                        ; ?>
        
                        <form action="../Features/voter.php" method="POST">
                            <input type="hidden" name="id_candidat" value="<?= $c->getId(); ?>">
                            <button class="btn-vote" type="submit">Voter</button>
                        </form>
        
                    <?php } else { ?>
                        <button class="btn-disabled" disabled>Déjà voté</button>
                    <?php } ?>
                </div>

            </div>

        <?php } ?>


    </div>

    <!-- FOOTER -->
    <footer class="text-center mt-5 p-4">
        <p>© 2026 IAM - Plateforme de vote étudiant</p>
    </footer>

</body>

</html>