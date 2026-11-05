<?php
session_start();
require_once('templates/inc/functions/functions.php');
require_once('templates/inc/functions/livraison_functions.php');

if (!is_login()) {
    http_response_code(401);
    exit('Session expirée.');
}

$id = isset($_GET['id']) && is_string($_GET['id'])
    ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Référence invalide.');
}

try {
    $path = livraison_attachment_path(
        $id,
        (int)$_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'],
        livraison_is_admin()
    );
} catch (Throwable $e) {
    error_log('Erreur pièce jointe Livraison : ' . $e->getMessage());
    http_response_code(500);
    exit('Impossible de charger la pièce jointe.');
}

if ($path === null) {
    http_response_code(404);
    exit('Pièce jointe introuvable.');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($path);
$allowedTypes = array('application/pdf', 'image/jpeg', 'image/png');
if (!in_array($mime, $allowedTypes, true)) {
    http_response_code(415);
    exit('Type de fichier non autorisé.');
}

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
header('Content-Disposition: inline; filename="livraison-' . $id . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($path);
