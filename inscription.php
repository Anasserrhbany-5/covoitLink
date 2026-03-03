<?php
// inscription.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = trim($_POST['prenom']);
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $role = $_POST['role'];
    $mot_de_passe = $_POST['mot_de_passe'];
    $confirmer_mot_de_passe = $_POST['confirmer_mot_de_passe'];

    // Validation
    if ($mot_de_passe !== $confirmer_mot_de_passe) {
        header('Location: auth.html?error=password_mismatch');
        exit;
    }

    // Vérifier si l'email existe déjà
    $stmt = $pdo->prepare("SELECT id FROM Utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        header('Location: auth.html?error=email_exists');
        exit;
    }

    // Hasher le mot de passe
    $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    // Insérer l'utilisateur
    $stmt = $pdo->prepare("INSERT INTO Utilisateur (prenom, nom, email, telephone, role, mot_de_passe) VALUES (?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$prenom, $nom, $email, $telephone, $role, $mot_de_passe_hash])) {
        // Démarrer la session
        session_start();
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = $role;
        $_SESSION['user_name'] = $prenom . ' ' . $nom;
        
        header('Location: index.html?success=registered');
        exit;
    } else {
        header('Location: auth.html?error=registration_failed');
        exit;
    }
}
?>