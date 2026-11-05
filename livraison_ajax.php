<?php
session_start();
require_once('templates/inc/functions/functions.php');
require_once('templates/inc/functions/livraison_functions.php');

header('Content-Type: application/json; charset=utf-8');

function livraison_ajax_response($success, $message, $statusCode = 200, $data = array())
{
    http_response_code($statusCode);
    echo json_encode(array_merge(array(
        'success' => $success,
        'message' => $message
    ), $data));
    exit;
}

if (!is_login()) {
    livraison_ajax_response(false, 'Session expirée. Veuillez vous reconnecter.', 401);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    livraison_ajax_response(false, 'Méthode non autorisée.', 405);
}

$action = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : '';
$isAdmin = livraison_is_admin();
$userId = (int)$_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
$changesState = in_array($action, array(
    'save_shipment',
    'validate_shipment',
    'reject_shipment',
    'validate_commission'
), true);
$functionName = 'livraison_ajax_dispatch';

if ($changesState) {
    $token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (empty($_SESSION['livraison_csrf_token'])
        || !hash_equals($_SESSION['livraison_csrf_token'], $token)) {
        livraison_ajax_response(false, 'Jeton de sécurité invalide. Rechargez la page.', 403);
    }
}

try {
    switch ($action) {
        case 'save_shipment':
            if ($isAdmin && empty($_POST['id_livraison'])) {
                livraison_ajax_response(false, 'La création des colis est réservée aux Commerciaux.', 403);
            }
            $functionName = 'livraison_save_shipment';
            $id = livraison_save_shipment($_POST, isset($_FILES['attachment']) ? $_FILES['attachment'] : null, $userId, $isAdmin);
            livraison_ajax_response(true, 'Colis enregistré.', 200, array('id_livraison' => $id));

        case 'validate_shipment':
            if (!$isAdmin) {
                livraison_ajax_response(false, 'Accès réservé à l’administrateur.', 403);
            }
            $commission = isset($_POST['commission_amount']) && is_string($_POST['commission_amount'])
                ? trim($_POST['commission_amount']) : '';
            try {
                $commission = livraison_normalize_commission_amount($commission);
            } catch (InvalidArgumentException $e) {
                livraison_ajax_response(false, $e->getMessage(), 422);
            }
            $functionName = 'livraison_validate_shipment';
            livraison_validate_shipment(
                livraison_request_id(isset($_POST['id_livraison']) ? $_POST['id_livraison'] : ''),
                $commission,
                $userId
            );
            livraison_ajax_response(true, 'Colis validé. Le compte a été débité et la commission est en attente.');

        case 'reject_shipment':
            if (!$isAdmin) {
                livraison_ajax_response(false, 'Accès réservé à l’administrateur.', 403);
            }
            $functionName = 'livraison_reject_shipment';
            livraison_reject_shipment(
                livraison_request_id(isset($_POST['id_livraison']) ? $_POST['id_livraison'] : '')
            );
            livraison_ajax_response(true, 'Colis refusé.');

        case 'validate_commission':
            if (!$isAdmin) {
                livraison_ajax_response(false, 'Accès réservé à l’administrateur.', 403);
            }
            $functionName = 'livraison_validate_commission';
            livraison_validate_commission(
                livraison_request_id(isset($_POST['id_livraison']) ? $_POST['id_livraison'] : ''),
                $userId
            );
            livraison_ajax_response(true, 'Commission validée et créditée au compte.');

        default:
            livraison_ajax_response(false, 'Action inconnue.', 400);
    }
} catch (InvalidArgumentException $e) {
    livraison_ajax_response(false, $e->getMessage(), 422);
} catch (PDOException $e) {
    livraison_log_ajax_pdo_exception($e, $action, $functionName);
    livraison_ajax_response(false, 'Le traitement a échoué à cause d’une erreur de base de données.', 500);
} catch (RuntimeException $e) {
    livraison_ajax_response(false, $e->getMessage(), 409);
} catch (Throwable $e) {
    error_log('Erreur module Livraison : ' . $e->getMessage());
    livraison_ajax_response(false, 'Une erreur est survenue pendant le traitement du colis.', 500);
}
