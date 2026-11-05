<?php
    require_once('templates/inc/partials/header.php');
    require_once('templates/inc/partials/main.php');
    $paiements = ajax_getall_paiements_to_validate();
    $idm_comptes = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
?>

                           
                                    <div class="col-xl-12">
								<div id="panel-1" class="panel">
                                    <div class="panel-hdr">
                                        <h2>
                                            Paiement <span class="fw-300"><i>Liste</i></span>
                                        </h2>
                                        <div class="panel-toolbar">
                                            <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                                            <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                                            <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
                                        </div>
                                    </div>
                                    <div class="panel-container show">
                                        <div class="panel-content">

                                            <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                                                <thead class="bg-primary-600">
                                                    <tr>
                                                        <!-- Affichage manuel des noms des colonnes -->
                                                        <th>ID Paiement</th>
                                                        <th>Operateur</th>
                                                        <th>Type Paiement</th>
                                                       
                                                        <th>Date Création</th>
                                                        <th>Date Reçu</th>
                                                        <th>Montant</th>
                                                        <th>Post User</th>
                                                        <th>Status</th>
                                                        <th># Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php while ($row = $paiements->fetch()) { ?>
                                                    <tr>
                                                        <!-- Affichage des valeurs pour chaque ligne de paiement -->
                                                        <td><?php echo htmlspecialchars($row['id_paiement']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['nom_fr']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['type_paiement']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['numero_de_ligne_orange']); ?>
                                                        <?php echo htmlspecialchars($row['rc_orange']); ?>
                                                        <?php echo htmlspecialchars($row['numero_cin_orange']); ?>
                                                        <?php echo htmlspecialchars($row['numero_carte_sejour_orange']); ?>
                                                        <?php echo htmlspecialchars($row['numero_passeport_orange']); ?>
                                                        <?php echo htmlspecialchars($row['numero_de_ligne_inwi']); ?>
                                                        <?php echo htmlspecialchars($row['numero_de_telephone_fix_iam']); ?>
                                                        <?php echo htmlspecialchars($row['numero_de_telephone_mobile_iam']); ?>
                                                        <?php echo htmlspecialchars($row['identifiant_de_paiement_iam']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['date_paiement']); ?></td>
                                                        <td><span class="text-success"><?php echo htmlspecialchars($row['montant']); ?> DHS</span></td>
                                                        <td><?php echo htmlspecialchars($row['post_user']); ?></td>
                                                        <td><?php echo $row['status_']; ?></td>

                                                        <td>
                                                            <?php if ($row['status_paiement'] == 5) { ?>
                                                                <button type="button" data-toggle="modal" data-target="#detail_modal" onclick="showModalValidationPaiement(<?php echo htmlspecialchars(json_encode($row)); ?>)" class="btn btn-success btn-pills">
                                                                    Valider
                                                                </button>
                                                                <button type="button" onclick="refuser_paiement('<?php echo $row['id_paiement']; ?>')" class="btn btn-danger btn-pills">
                                                                    Refusé
                                                                </button>
                                                            <?php } ?>
                                                        </td>

                                                    </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                            <br>
                                        </div>
                                    </div>
                                </div>

                                    </div>
                    
                <div class="modal fade" id="detail_modal" tabindex="-1" role="dialog" aria-hidden="true">
                                                <div class="modal-dialog modal-lg" role="document">
                                                    <div class="modal-content">
                                                        
                                                    </div>
                                                </div>
                                            </div>

     
<?php
    require_once('templates/inc/partials/footer.php');
?>


          
              
<?php
    require_once('templates/inc/partials/footer.php');
?>

      <script type="text/javascript">
          $('#dt-basic-example').dataTable(
                {
                    responsive: true
                }
            );
      </script>