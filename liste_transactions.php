<?php
    require_once('templates/inc/partials/header.php');
    require_once('templates/inc/partials/main.php');
    $fichiers = ajax_get_all_transactions_current_user();
    $idm_comptes = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
?>

                           
                                    <div class="col-xl-12">
								<div id="panel-1" class="panel">
                                    <div class="panel-hdr">
                                        <h2>
                                            Transactions <span class="fw-300"><i>Historique</i></span>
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
                                                        <th>id trans</th>
                                                        <th>Date trans</th>
                                                        <th>Type Trans</th>
                                                        <th>Post</th>
                                                        <th>Réf</th>
                                                        <th>Motif trans</th>
                                                        <th>Solde avant trans</th>
                                                        <th>Solde apres trans</th>
                                                        <th>Montant trans</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php  while($row=$fichiers->fetch()) { ?>
                                                    <tr>
                                                        <td><?php echo $row['id_transaction']; ?></td>
                                                        <td><?php echo $row['date_transactions']; ?></td>
                                                        <td><span class="badge badge-primary text-wrap"><?php echo $row['libelle_type_transaction']; ?></span></td>
                                                        <td><?php echo $row['pos_']; ?></td>
                                                        <td>
                                                            <?php echo $row['ref_']; ?>
                                                            <?php echo $row['ref_fichier_']; ?>
                                                            <?php echo htmlspecialchars($row['numero_de_ligne_orange']); ?>
                                                            <?php echo htmlspecialchars($row['rc_orange']); ?>
                                                            <?php echo htmlspecialchars($row['numero_cin_orange']); ?>
                                                            <?php echo htmlspecialchars($row['numero_carte_sejour_orange']); ?>
                                                            <?php echo htmlspecialchars($row['numero_passeport_orange']); ?>
                                                            <?php echo htmlspecialchars($row['numero_de_ligne_inwi']); ?>
                                                            <?php echo htmlspecialchars($row['numero_de_telephone_fix_iam']); ?>
                                                            <?php echo htmlspecialchars($row['numero_de_telephone_mobile_iam']); ?>
                                                            <?php echo htmlspecialchars($row['identifiant_de_paiement_iam']); ?>
                                                        </th>
                                                        <th><?php echo $row['motif_transactions']; ?></th>
                                                        <th><span class="text-primary"><?php echo $row['solde_avant_transactions']; ?> DHS</span></th>
                                                        <th><span class="text-primary"><?php echo $row['solde_apres_transactions']; ?> DHS</span></th>
                                                        <th>
                                                            <?php if($row['id_type_transaction']==1 || $row['id_type_transaction']==3){ ?>
                                                                <span class="text-success">+ <?php echo $row['montant_transactions']; ?> DHS</span>
                                                            <?php }else{ ?>
                                                                <span class="text-danger">- <?php echo $row['montant_transactions']; ?> DHS</span>
                                                            <?php } ?>
                                                        </th>
                                                        <th>
                                                            <?php if($row['status_transactions']<3){ ?>
                                                                <span class="badge badge-warning text-wrap">En attent commision</span>
                                                            <?php }else{ ?>
                                                                <span class="badge badge-success text-wrap">Transaction cloturé</span>
                                                            <?php } ?>
                                                        </th>
                                                    </tr>
                                                    <?php } ?>
                                                </tbody>
                                                <!-- <tfoot>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>nom</th>
                                                        <th>Date création</th>
                                                        <th>Date Reçu</th>
                                                        <th>Réf</th>
                                                        <th>Status</th>
                                                        <th>Banque</th>
                                                        <th>Montant</th>
                                                        <th></th>
                                                    </tr>
                                                </tfoot> -->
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
                    responsive: true,
                    order: [[1, 'desc']]
                }
            );
      </script>