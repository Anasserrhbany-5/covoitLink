<?php
// trajet_recherche.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lieu_depart = trim($_POST['depart']);
    $lieu_arrivee = trim($_POST['destination']);
    $date_trajet = $_POST['date_trajet'];
    $nb_places = intval($_POST['nb_places']);

    // Rechercher les trajets correspondants
    $stmt = $pdo->prepare("
        SELECT t.*, u.prenom, u.nom, u.note_moyenne 
        FROM Trajet t 
        JOIN Utilisateur u ON t.conducteur_id = u.id 
        WHERE t.lieu_depart LIKE ? 
        AND t.lieu_arrivee LIKE ? 
        AND DATE(t.date_heure_depart) = ? 
        AND t.nb_places_disponibles >= ? 
        AND t.statut = 'actif'
        ORDER BY t.date_heure_depart
    ");
    
    $stmt->execute(["%$lieu_depart%", "%$lieu_arrivee%", $date_trajet, $nb_places]);
    $trajets = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Stocker les résultats dans la session pour les afficher
    session_start();
    $_SESSION['search_results'] = $trajets;
    $_SESSION['search_params'] = [
        'depart' => $lieu_depart,
        'destination' => $lieu_arrivee,
        'date' => $date_trajet,
        'places' => $nb_places
    ];
    
    header('Location: reserver.html');
    exit;
}
?>