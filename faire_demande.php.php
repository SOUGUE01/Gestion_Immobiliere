<?php
require_once 'init.php';

// Si non connecté, on renvoie à la connexion
if (!isset($_SESSION['id'])) {
    header('Location: connexion.php');
    exit;
}

// Récupération de l'ID du bien
$id_bien = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_bien > 0) {
    // Ici, insère ton code pour enregistrer la demande de visite
    // $stmt = $db->prepare("INSERT INTO demandes_visite ...");
    // $stmt->execute([...]);
    
    // Après traitement, on redirige vers la page des demandes (Demande.php)
    header('Location: Demande.php');
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>