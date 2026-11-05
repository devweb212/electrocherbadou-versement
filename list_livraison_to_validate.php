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

$shipments = livraison_get_shipments(0, true);
$csrfToken = livraison_csrf_token();
?>
<div class="col-xl-12">
    <div class="panel">
        <div class="panel-hdr"><h2>RAK EURO LOGISTICS <span class="fw-300"><i>Validation des colis</i></span></h2></div>
        <div class="panel-container show">
            <div class="panel-content">
                <table id="livraison-validation-table" class="table table-bordered table-hover table-striped w-100">
                    <thead class="bg-primary-600">
                        <tr><th>Référence</th><th>Pays de destination</th><th>Mode</th><th>Destinataire</th><th>Téléphone</th><th>Code postal</th><th>Commercial</th><th>Date</th><th>Montant</th><th>Pièce jointe</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($shipments as $shipment) {
                            if ((int)$shipment['status'] !== 5) {
                                continue;
                            }
                            ?>
                            <tr>
                                <td><?php echo livraison_h($shipment['reference_colis']); ?></td>
                                <td><?php echo livraison_h($shipment['pays_destination'] ?: 'Non renseigné'); ?></td>
                                <td><?php echo livraison_h($shipment['mode']); ?></td>
                                <td><?php echo livraison_h($shipment['nom_prenom']); ?><br><?php echo livraison_h($shipment['adresse']); ?>, <?php echo livraison_h($shipment['ville']); ?></td>
                                <td><?php echo livraison_h($shipment['telephone']); ?></td>
                                <td><?php echo livraison_h($shipment['code_postal'] ?: '—'); ?></td>
                                <td><?php echo livraison_h(trim($shipment['commercial_nom'] . ' ' . $shipment['commercial_prenom'])); ?> (<?php echo livraison_h($shipment['commercial_post']); ?>)</td>
                                <td><?php echo livraison_h($shipment['date_livraison']); ?></td>
                                <td><?php echo livraison_h($shipment['montant_livraison']); ?> DHS</td>
                                <td>
                                    <?php if (!empty($shipment['attachment_path'])) { ?>
                                        <a href="livraison_attachment.php?id=<?php echo (int)$shipment['id_livraison']; ?>" target="_blank" rel="noopener">Ouvrir</a>
                                    <?php } else { echo 'Aucun fichier'; } ?>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-success btn-xs btn-pills"
                                            data-shipment="<?php echo livraison_h(json_encode($shipment, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)); ?>"
                                            onclick="livraisonOpenValidationModal(this)">Valider</button>
                                    <button type="button" class="btn btn-danger btn-xs btn-pills"
                                            onclick="livraisonRejectShipment(<?php echo (int)$shipment['id_livraison']; ?>)">Refuser</button>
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
<div class="modal fade" id="livraison-validation-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="livraison-validation-form">
                <div class="modal-header">
                    <h5 class="modal-title">Valider la livraison</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <dl class="row mb-4" id="livraison-validation-details"></dl>
                    <div class="form-group">
                        <label for="livraison-validation-commission">Commission à attribuer au commercial (DH)</label>
                        <input type="number" id="livraison-validation-commission"
                               class="form-control" min="0" max="99999999.99"
                               step="0.01" inputmode="decimal" required>
                        <small class="form-text text-muted">Saisissez le montant fixe à créditer au commercial après validation de la commission.</small>
                    </div>
                    <input type="hidden" id="livraison-validation-id">
                    <input type="hidden" id="livraison-validation-csrf" value="<?php echo livraison_h($csrfToken); ?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Confirmer la validation</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once('templates/inc/partials/footer.php'); ?>
<script src="js/WalidBentaleb/livraison.js"></script>
<script>livraisonInitializeTable();</script>
