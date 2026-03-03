<?php
// connexion.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];

    // Récupérer l'utilisateur
    $stmt = $pdo->prepare("SELECT id, prenom, nom, email, role, mot_de_passe FROM Utilisateur WHERE email = ? AND statut = 'actif'");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
        // Démarrer la session
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['prenom'] . ' ' . $user['nom'];
        
        header('Location: index.html?success=logged_in');
        exit;
    } else {
        header('Location: auth.html?error=invalid_credentials');
        exit;
    }
}
?>