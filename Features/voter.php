<?php
session_start();
require_once("../Config/config.php");
require_once("../Class/etudiant.php");
require_once("../Class/candidat.php");
require_once("../Class/vote.php");


// Protection contre l'accès direct via URL 
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id_candidat'])) {
    header("Location:../Views/liste_des_candidats.php");
    exit();
}


$id_etudiant = $_SESSION['id_etudiant'];
$id_candidat = $_POST['id_candidat'] ?? null; 


try {
    // Vérification d'unicité de vote.
    $check = $conn->prepare("SELECT a_deja_vote FROM etudiants WHERE id_etudiant = ?");
    $check->execute([$id_etudiant]);
    $statut = $check->fetchColumn();

    if ($statut == 1) {
        die("Erreur : Vous avez déjà transmis votre vote pour ce scrutin.");
    }


    // Début de la Transaction (Sécurité des données)
    $conn->beginTransaction();


    // Enregistrement du vote
    $sqlVote = "INSERT INTO votes (id_etudiant, id_candidat, date_vote) VALUES (?, ?, NOW())";
    $stmtVote = $conn->prepare($sqlVote);
    if ($stmtVote->execute([$id_etudiant, $id_candidat])) {
        $_SESSION['success_message'] = "Vote enregistré avec succès !";
    } else {
        $_SESSION['error_message'] = "Erreur lors du vote.";
        header("Location:../Views/liste_des_candidats.php");
        exit();
    }


    // Mise à jour du statut de l'étudiant
    $sqlModif = "UPDATE etudiants SET a_deja_vote = 1 WHERE id_etudiant = ?";
    $stmtModif = $conn->prepare($sqlModif);
    $stmtModif->execute([$id_etudiant]);

    
    //Validation d'envois des données vers la bd après le beginTransact pour sécurisé les données
    $conn->commit();

    
    //Redirection vers la liste après l'enregistrement du vote
    header("Location: ../Views/liste_des_candidats.php");
    exit();


} catch (Exception $e) {
    // En cas d'erreur on annule tout pour éviter les doublons
    $conn->rollBack(); //rollback permet d'annulé la sauvegarde si le reseau est couper par exemple.
    die("Une erreur technique est survenue. Votre vote n'a pas été pris en compte.");
}
