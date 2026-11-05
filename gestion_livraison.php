<?php
require_once('templates/inc/partials/header.php');
if (!is_login()) {
    exit();
}
require_once('templates/inc/partials/main.php');
require_once('templates/inc/functions/livraison_functions.php');

$isAdmin = livraison_is_admin();
$userId = (int)$_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
$shipments = livraison_get_shipments($userId, $isAdmin);
$csrfToken = livraison_csrf_token();
?>

<div class="col-xl-12">
    <div class="panel">
        <div class="panel-hdr">
            <h2>RAK EURO LOGISTICS <span class="fw-300"><i>Gestion des colis</i></span></h2>
        </div>
        <div class="panel-container show">
            <div class="panel-content">
                <?php if (!$isAdmin) { ?>
                    <button type="button" class="btn btn-success btn-pills mb-3"
                            onclick="livraisonOpenForm()">Nouveau colis</button>
                <?php } ?>
                <div class="form-group">
                    <label for="livraison-status-filter">Filtrer par statut</label>
                    <select id="livraison-status-filter" class="form-control">
                        <option value="">Tous les statuts</option>
                        <option value="En attente de validation">En attente de validation</option>
                        <option value="Refusée">Refusée</option>
                        <option value="Approuvée - commission en attente">Approuvée - commission en attente</option>
                        <option value="Terminée">Terminée</option>
                    </select>
                </div>
                <table id="livraison-table" class="table table-bordered table-hover table-striped w-100">
                    <thead class="bg-primary-600">
                        <tr>
                            <th>Référence</th>
                            <th>Pays de destination</th>
                            <th>Mode</th>
                            <th>Nom et Prénom</th>
                            <th>Téléphone</th>
                            <th>Ville</th>
                            <?php if ($isAdmin) { ?><th>Commercial</th><?php } ?>
                            <th>Date</th>
                            <th>Montant</th>
                            <th class="livraison-status-column">Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($shipments as $shipment) {
                            $shipment['status_label'] = livraison_status_label($shipment);
                            ?>
                            <tr data-status="<?php echo livraison_h($shipment['status_label']); ?>">
                                <td><?php echo livraison_h($shipment['reference_colis']); ?></td>
                                <td><?php echo livraison_h($shipment['pays_destination'] ?: 'Non renseigné'); ?></td>
                                <td><?php echo livraison_h($shipment['mode']); ?></td>
                                <td><?php echo livraison_h($shipment['nom_prenom']); ?></td>
                                <td><?php echo livraison_h($shipment['telephone']); ?></td>
                                <td><?php echo livraison_h($shipment['ville']); ?></td>
                                <?php if ($isAdmin) { ?>
                                    <td><?php echo livraison_h(trim($shipment['commercial_nom'] . ' ' . $shipment['commercial_prenom'])); ?>
                                        (<?php echo livraison_h($shipment['commercial_post']); ?>)</td>
                                <?php } ?>
                                <td><?php echo livraison_h($shipment['date_livraison']); ?></td>
                                <td><span class="text-primary"><?php echo livraison_h($shipment['montant_livraison']); ?> DHS</span></td>
                                <td><?php echo livraison_h($shipment['status_label']); ?></td>
                                <td>
                                    <a class="btn btn-info btn-xs btn-pills"
                                       href="livraison_receipt.php?id=<?php echo (int)$shipment['id_livraison']; ?>"
                                       target="_blank" rel="noopener">Imprimer</a>
                                    <?php if ((int)$shipment['status'] === 5) { ?>
                                        <button type="button" class="btn btn-primary btn-xs btn-pills"
                                                data-shipment="<?php echo livraison_h(json_encode($shipment, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)); ?>"
                                                onclick="livraisonOpenForm(this)">Modifier</button>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="livraison-form-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="livraison-form" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">RAK EURO LOGISTICS - Nouveau colis</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo livraison_h($csrfToken); ?>">
                    <input type="hidden" name="id_livraison" id="id_livraison">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="pays_destination">Pays de destination</label>
                            <select name="pays_destination" id="pays_destination"
                                    class="select2 form-control w-100" required>
                                <option value="">Sélectionnez un pays</option>
                                <?php foreach (livraison_get_countries() as $country) { ?>
                                    <option value="<?php echo livraison_h($country); ?>"><?php echo livraison_h($country); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="mode">Mode</label>
                            <select name="mode" id="mode" class="form-control" required>
                                <option value="Livraison à domicile" selected>Livraison à domicile</option>
                                <option value="Retrait en agence">Retrait en agence</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="nom_prenom">Nom et Prénom</label>
                            <input type="text" name="nom_prenom" id="nom_prenom" class="form-control" maxlength="190" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="telephone">Téléphone</label>
                            <input type="tel" name="telephone" id="telephone" class="form-control" maxlength="40" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="adresse">Adresse</label>
                        <input type="text" name="adresse" id="adresse" class="form-control" maxlength="500" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="ville">Ville</label>
                            <input type="text" name="ville" id="ville" class="form-control" maxlength="120" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="code_postal">Code postal</label>
                            <input type="text" name="code_postal" id="code_postal"
                                   class="form-control" maxlength="20" autocomplete="postal-code">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="date_livraison">Date</label>
                            <input type="date" name="date_livraison" id="date_livraison" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="montant_livraison">Montant de livraison (DHS)</label>
                            <input type="number" name="montant_livraison" id="montant_livraison"
                                   class="form-control" min="0.01" step="0.01" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="attachment">Attachement (Scan) - PDF, JPG ou PNG (10 Mo max.)</label>
                            <input type="file" name="attachment" id="attachment" class="form-control-file"
                                   accept=".pdf,.jpg,.jpeg,.png">
                            <small id="livraison-current-attachment" class="form-text text-muted"></small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">OK / Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once('templates/inc/partials/footer.php'); ?>
<script src="js/WalidBentaleb/livraison.js"></script>
<script>
    livraisonInitializeTable();
</script>
