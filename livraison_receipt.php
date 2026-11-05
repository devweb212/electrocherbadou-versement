<?php
require_once('templates/inc/partials/header.php');
require_once('templates/inc/functions/livraison_functions.php');

$idValue = isset($_GET['id']) && is_string($_GET['id']) ? $_GET['id'] : '';
try {
    $shipmentId = livraison_request_id($idValue);
} catch (InvalidArgumentException $e) {
    http_response_code(400);
    require_once('templates/inc/partials/main.php');
    echo '<div class="alert alert-danger">Référence de colis invalide.</div>';
    require_once('templates/inc/partials/footer.php');
    exit();
}

$isAdmin = livraison_is_admin();
$userId = (int)$_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
$shipment = livraison_get_shipment($shipmentId, $userId, $isAdmin);

if (!$shipment) {
    http_response_code(404);
    require_once('templates/inc/partials/main.php');
    echo '<div class="alert alert-danger">Colis introuvable ou accès non autorisé.</div>';
    require_once('templates/inc/partials/footer.php');
    exit();
}

$shipment['status_label'] = livraison_status_label($shipment);
$registeredAt = strtotime($shipment['created_at']);
$registeredAtLabel = $registeredAt === false
    ? $shipment['created_at']
    : date('d/m/Y H:i', $registeredAt);
$commissionIsApplicable = $shipment['commission_amount'] !== null
    && $shipment['commission_amount'] !== '';
?>
<style>
    .livraison-receipt {
        max-width: 900px;
        margin: 24px auto;
        padding: 38px;
        background: #fff;
        color: #233044;
        border: 1px solid #dfe4ea;
        box-shadow: 0 8px 28px rgba(30, 45, 65, .08);
        font-family: Arial, Helvetica, sans-serif;
    }
    .receipt-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding-bottom: 24px;
        border-bottom: 2px solid #153b5b;
    }
    .receipt-brand {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .receipt-brand-mark {
        display: flex;
        width: 58px;
        height: 58px;
        align-items: center;
        justify-content: center;
        border: 2px solid #153b5b;
        border-radius: 50%;
        color: #153b5b;
        font-size: 19px;
        font-weight: 700;
        letter-spacing: 1px;
    }
    .receipt-brand h1 {
        margin: 0;
        color: #153b5b;
        font-size: 22px;
        font-weight: 700;
    }
    .receipt-brand p,
    .receipt-registration {
        margin: 5px 0 0;
        color: #657487;
        font-size: 13px;
    }
    .receipt-reference {
        margin: 28px 0;
        padding: 18px 22px;
        background: #f1f5f8;
        border-left: 5px solid #153b5b;
    }
    .receipt-reference span {
        display: block;
        color: #657487;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }
    .receipt-reference strong {
        display: block;
        margin-top: 5px;
        color: #153b5b;
        font-size: 25px;
    }
    .receipt-sections {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .receipt-section {
        padding: 20px;
        border: 1px solid #e1e6eb;
        border-radius: 4px;
    }
    .receipt-section h2 {
        margin: 0 0 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e1e6eb;
        color: #153b5b;
        font-size: 15px;
        text-transform: uppercase;
    }
    .receipt-field {
        margin: 0 0 13px;
    }
    .receipt-field:last-child {
        margin-bottom: 0;
    }
    .receipt-field dt {
        color: #657487;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
    }
    .receipt-field dd {
        margin: 4px 0 0;
        color: #233044;
        font-size: 14px;
        overflow-wrap: anywhere;
    }
    .receipt-amount {
        color: #153b5b !important;
        font-size: 18px !important;
        font-weight: 700;
    }
    .receipt-status {
        display: inline-block;
        padding: 6px 10px;
        border: 1px solid #cbd6df;
        border-radius: 20px;
        font-weight: 700;
    }
    .receipt-footer {
        margin-top: 26px;
        padding-top: 15px;
        border-top: 1px solid #e1e6eb;
        color: #657487;
        font-size: 12px;
        text-align: center;
    }
    .receipt-actions {
        max-width: 900px;
        margin: 0 auto 30px;
        text-align: right;
    }
    @media (max-width: 767px) {
        .livraison-receipt {
            margin: 12px;
            padding: 22px;
        }
        .receipt-header {
            align-items: flex-start;
            flex-direction: column;
        }
        .receipt-sections {
            grid-template-columns: 1fr;
        }
    }
    @media print {
        @page {
            size: A4;
            margin: 14mm;
        }
        body * {
            visibility: hidden !important;
        }
        #livraison-receipt,
        #livraison-receipt * {
            visibility: visible !important;
        }
        #livraison-receipt {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 0;
            border: 0;
            box-shadow: none;
        }
        .receipt-actions {
            display: none !important;
        }
        .receipt-sections {
            grid-template-columns: 1fr 1fr;
        }
        .receipt-section {
            break-inside: avoid;
        }
    }
</style>

<?php require_once('templates/inc/partials/main.php'); ?>
<section id="livraison-receipt" class="livraison-receipt">
    <header class="receipt-header">
        <div class="receipt-brand">
            <div class="receipt-brand-mark" aria-hidden="true">RAK</div>
            <div>
                <h1>RAK EURO LOGISTICS</h1>
                <p>Reçu de livraison</p>
            </div>
        </div>
        <p class="receipt-registration">
            <strong>Date d’enregistrement</strong><br>
            <?php echo livraison_h($registeredAtLabel); ?>
        </p>
    </header>

    <div class="receipt-reference">
        <span>Référence du colis</span>
        <strong><?php echo livraison_h($shipment['reference_colis']); ?></strong>
    </div>

    <div class="receipt-sections">
        <section class="receipt-section">
            <h2>Destinataire</h2>
            <dl>
                <div class="receipt-field">
                    <dt>Nom et prénom</dt>
                    <dd><?php echo livraison_h($shipment['nom_prenom']); ?></dd>
                </div>
                <div class="receipt-field">
                    <dt>Téléphone</dt>
                    <dd><?php echo livraison_h($shipment['telephone']); ?></dd>
                </div>
                <div class="receipt-field">
                    <dt>Adresse</dt>
                    <dd><?php echo livraison_h($shipment['adresse']); ?></dd>
                </div>
                <div class="receipt-field">
                    <dt>Ville et code postal</dt>
                    <dd><?php echo livraison_h($shipment['ville']); ?>
                        <?php if (!empty($shipment['code_postal'])) { ?>
                            <?php echo livraison_h($shipment['code_postal']); ?>
                        <?php } ?>
                    </dd>
                </div>
                <div class="receipt-field">
                    <dt>Pays de destination</dt>
                    <dd><?php echo livraison_h($shipment['pays_destination'] ?: 'Non renseigné'); ?></dd>
                </div>
            </dl>
        </section>

        <section class="receipt-section">
            <h2>Informations de livraison</h2>
            <dl>
                <div class="receipt-field">
                    <dt>Mode de livraison</dt>
                    <dd><?php echo livraison_h($shipment['mode']); ?></dd>
                </div>
                <div class="receipt-field">
                    <dt>Date de livraison</dt>
                    <dd><?php echo livraison_h($shipment['date_livraison']); ?></dd>
                </div>
                <div class="receipt-field">
                    <dt>Montant de livraison</dt>
                    <dd class="receipt-amount"><?php echo livraison_h(number_format((float)$shipment['montant_livraison'], 2, ',', ' ')); ?> DH</dd>
                </div>
                <?php if ($commissionIsApplicable) { ?>
                    <div class="receipt-field">
                        <dt>Commission fixe</dt>
                        <dd><?php echo livraison_h(number_format((float)$shipment['commission_amount'], 2, ',', ' ')); ?> DH</dd>
                    </div>
                <?php } ?>
                <div class="receipt-field">
                   
                </div>
            </dl>
        </section>
    </div>

    <footer class="receipt-footer">
        RAK EURO LOGISTICS — Document interne de suivi de livraison.
    </footer>
</section>
<div class="receipt-actions">
    <button type="button" class="btn btn-primary" onclick="window.print()">Imprimer le reçu</button>
</div>
<?php require_once('templates/inc/partials/footer.php'); ?>
