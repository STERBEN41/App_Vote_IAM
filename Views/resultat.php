<?php
//Pour retourner l'erreur si il y en a.
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once("../Config/config.php");

// Sécurité : utilisateur connecté
if (!isset($_SESSION['id_etudiant'])) {
    header("Location: connexion.php");
    exit();
}


// Requête sécurisée
$sql = "SELECT 
            e.id_etudiant,
            e.nom,
            e.prenom,
            COUNT(v.id_candidat) AS total_votes
        FROM candidats c
        JOIN etudiants e ON c.id_candidat = e.id_etudiant
        LEFT JOIN votes v ON c.id_candidat = v.id_candidat
        GROUP BY e.id_etudiant, e.nom, e.prenom
        ORDER BY total_votes DESC";

$requete = $conn->prepare($sql);
$requete->execute();
$resultats = $requete->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Assets/Css/resultat.css">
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

    <h2 class="text-center mt-4">📊 Résultats des votes</h2>

    <div class="result-container">

        <table class="result-table">
            <thead>
                <tr>
                    <th>Rang</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Votes</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($resultats as $index => $r) { ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($r['nom']) ?></td>
                        <td><?= htmlspecialchars($r['prenom']) ?></td>
                        <td><?= $r['total_votes'] ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>

    <div class="footer">
        
        <!-- FOOTER -->
        <footer class="text-center mt-5 p-4">
            <p>© 2026 IAM - Plateforme de vote étudiant</p>
        </footer>

    </div>

</body>
</html>