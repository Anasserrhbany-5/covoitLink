<?php
// deconnexion.php
session_start();
session_destroy();
header('Location: index.html?success=logged_out');
exit;
?>