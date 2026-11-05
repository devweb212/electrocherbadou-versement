<?php
require_once('templates/inc/partials/header.php');
if (!is_login()) {
    exit();
}
require_once('templates/inc/partials/main.php');
require_once('templates/inc/functions/livraison_functions.php');

if (!livraison_is_admin()) {
    http_response_code(403);
    echo '<div class="alert alert-danger">Accès réservé à l’administrateur.</div>';
    require_once('templates/inc/partials/footer.php');
    exit();
}

$transactions = livraison_get_transactions_to_validate();
$csrfToken = livraison_csrf_token();
?>
<div class="col-xl-12">
    <div class="panel">
        <div class="panel-hdr"><h2>RAK EURO LOGISTICS <span class="fw-300"><i>Validation des commissions</i></span></h2></div>
        <div class="panel-container show">
            <div class="panel-content">
                <table id="livraison-commission-table" class="table table-bordered table-hover table-striped w-100">
                    <thead class="bg-primary-600">
                        <tr><th>N° transaction</th><th>Date</th><th>Référence colis</th><th>Pays de destination</th><th>Commercial</th><th>Mode</th><th>Montant livraison</th><th>Commission fixe à créditer</th><th>Statut</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $transaction) { ?>
                            <tr>
                                <td><?php echo (int)$transaction['id_transaction']; ?></td>
                                <td><?php echo livraison_h($transaction['date_transactions']); ?></td>
                                <td><?php echo livraison_h($transaction['reference_colis']); ?></td>
                                <td><?php echo livraison_h($transaction['pays_destination'] ?: 'Non renseigné'); ?></td>
                                <td><?php echo livraison_h(trim($transaction['commercial_nom'] . ' ' . $transaction['commercial_prenom'])); ?> (<?php echo livraison_h($transaction['commercial_post']); ?>)</td>
                                <td><?php echo livraison_h($transaction['mode']); ?></td>
                                <td><?php echo livraison_h($transaction['montant_livraison']); ?> DHS</td>
                                <td><?php echo livraison_h($transaction['commission_amount']); ?> DH</td>
                                <td><span class="badge badge-warning">En attente de commission</span></td>
                                <td>
                                    <button type="button" class="btn btn-success btn-xs btn-pills"
                                            onclick="livraisonValidateCommission(<?php echo (int)$transaction['id_livraison']; ?>)">Valider commission</button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <input type="hidden" id="livraison-validation-csrf" value="<?php echo livraison_h($csrfToken); ?>">
            </div>
        </div>
    </div>
</div>
<?php require_once('templates/inc/partials/footer.php'); ?>
<script src="js/WalidBentaleb/livraison.js"></script>
<script>livraisonInitializeTable();</script>
