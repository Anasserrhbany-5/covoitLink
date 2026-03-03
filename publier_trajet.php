<?php
// publier_trajet.php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: auth.html?error=not_logged_in');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conducteur_id = $_SESSION['user_id'];
    $lieu_depart = trim($_POST['depart']);
    $lieu_arrivee = trim($_POST['destination']);
    $date = $_POST['date'];
    $heure = $_POST['heure'];
    $nb_places_total = intval($_POST['places']);
    $prix_par_place = floatval($_POST['prix']);
    $informations_complementaires = trim($_POST['infos']);

    // Combiner date et heure
    $date_heure_depart = $date . ' ' . $heure;

    // Insérer le trajet
    $stmt = $pdo->prepare("INSERT INTO Trajet (conducteur_id, lieu_depart, lieu_arrivee, date_heure_depart, nb_places_total, nb_places_disponibles, prix_par_place, informations_complementaires) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$conducteur_id, $lieu_depart, $lieu_arrivee, $date_heure_depart, $nb_places_total, $nb_places_total, $prix_par_place, $informations_complementaires])) {
        header('Location: propose.html?success=trajet_published');
        exit;
    } else {
        header('Location: propose.html?error=publication_failed');
        exit;
    }
}
?>