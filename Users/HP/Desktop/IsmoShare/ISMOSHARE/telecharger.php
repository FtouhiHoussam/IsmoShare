<?php
session_start();
include("code-conexionAvecDB.php");
extract($_GET);extract($_SESSION);
if ($id_user && $chemin && $id_r) {
    $reqi = $db->prepare("INSERT INTO TELECHARGEMENT (ID_USER, ID_RESSOURCE, DATE_TEL) VALUES (?, ?, NOW())");
    $reqi->execute([$id_user,$id_r]);
    if (file_exists($chemin)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($chemin) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($chemin));
        readfile($chemin);
        exit;
    } else {
        echo "Fichier introuvable.";
    }
} else {
    echo "Paramètres manquants ou utilisateur non connecté.";
}
