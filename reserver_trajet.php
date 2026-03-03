<?php
// reserver_trajet.php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: auth.html?error=not_logged_in');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $trajet_id = intval($_POST['trajet_id']);
    $passager_id = $_SESSION['user_id'];
    $nb_places_reservees = intval($_POST['nb_places']);

    // Vérifier si le trajet existe et a assez de places
    $stmt = $pdo->prepare("SELECT * FROM Trajet WHERE id = ? AND nb_places_disponibles >= ? AND statut = 'actif'");
    $stmt->execute([$trajet_id, $nb_places_reservees]);
    $trajet = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$trajet) {
        header('Location: reserver.html?error=no_places_available');
        exit;
    }

    // Calculer le prix total
    $prix_total = $trajet['prix_par_place'] * $nb_places_reservees;

    // Créer la réservation
    $stmt = $pdo->prepare("INSERT INTO Reservation (trajet_id, passager_id, nb_places_reservees, prix_total, statut) VALUES (?, ?, ?, ?, 'en_attente')");
    
    if ($stmt->execute([$trajet_id, $passager_id, $nb_places_reservees, $prix_total])) {
        // Mettre à jour les places disponibles
        $new_places = $trajet['nb_places_disponibles'] - $nb_places_reservees;
        $stmt = $pdo->prepare("UPDATE Trajet SET nb_places_disponibles = ? WHERE id = ?");
        $stmt->execute([$new_places, $trajet_id]);
        
        header('Location: reserver.html?success=reservation_created');
        exit;
    } else {
        header('Location: reserver.html?error=reservation_failed');
        exit;
    }
}
?>