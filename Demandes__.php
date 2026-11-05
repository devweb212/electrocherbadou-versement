<?php
// table idm_produits etat=0 & action=0
// desc_mini_fr = REF
// nom_en = CIN
// prix_euros = Numero
// description_fr = Description Commercial :
// join idm_cat (id = marche) = (nom_fr = OPERATEUR)
// Join idm_sous_cat (id = bien) = (nom_fr = NOM_FORFAIT)

?>

<?php
    require_once('templates/inc/partials/header.php');
    require_once('templates/inc/partials/main.php');
    $demandes = ajax_get_all_demandes();
    $idm_comptes = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
?>
<?php if($_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven']=="admin"){ ?>

                           
                                    <div class="col-xl-12">
								<div id="panel-1" class="panel">
                                    <div class="panel-hdr">
                                        <h2>
                                            Versement <span class="fw-300"><i>Liste</i></span>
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
                                                        <th>Par</th>
                                                        <th>Pos</th>
                                                        <th>Solde</th>
                                                        <th>Réf</th>
                                                        <th>CIN</th>
                                                        <th>Numero</th>
                                                        <th>Nom</th>
                                                        <th>Desc Commercial</th>
                                                        <th>OPERATEUR</th>
                                                        <th>NOM FORFAIT</th>
                                                        <th>État</th>
                                                        <th>Commision</th>
                                                        <th># Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php  while($row=$demandes->fetch()) { ?>
                                                    <tr>
                                                        <td><?php echo $row['nom_']; ?></td>
                                                        <td><?php echo $row['pos_']; ?></td>
                                                        <td><span class="badge badge-primary text-wrap"><?php echo $row['solde_']; ?></span></td>
                                                        <td><?php echo $row['desc_mini_fr']; ?></td>
                                                        <td><?php echo $row['nom_en']; ?></td>
                                                        <td><?php echo $row['prix_euros']; ?></td>
                                                        <td><?php echo $row['nom_fr']; ?></td>
                                                        <td><?php echo $row['description_fr']; ?></td>
                                                        <td><?php echo $row['OPERATEUR']; ?></td>
                                                        <td><?php echo $row['NOM_FORFAIT']; ?></td>
                                                        <td><span class="badge badge-warning text-wrap">En cours de traitement</span></td>
                                                        <td><span class="badge badge-primary text-wrap"><h5><?php echo $row['commision']; ?> %</h5></span></td>
                                                        <td>
                                                            <button type="button" class="btn btn-danger btn-pills" data-toggle="modal" data-target="#detail_modal" onclick="load_validation_demande_modal('<?php echo $row['id']; ?>','<?php echo $row['commision']; ?>','<?php echo $row['desc_mini_fr']; ?>')">Valider</button>
                                                        </td>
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

<?php } ?>
     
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



 <div class="modal modal-alert fade" id="example-modal-alert" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Alert de sécurité</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><i class="fal fa-times"></i></span>
                </button>
            </div>
            <div class="modal-body">
                solde insuffisant
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">OK</button>
                <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
            </div>
        </div>
    </div>
</div>

