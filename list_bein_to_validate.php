<?php
    require_once('templates/inc/partials/header.php');
    require_once('templates/inc/partials/main.php');
    $fichiers = ajax_getallfichiers_to_validate_bein();
    $idm_comptes = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
?>
<?php if($_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven']=="admin"){ ?>
                           
                                    <div class="col-xl-12">
								<div id="panel-1" class="panel">
                                    <div class="panel-hdr">
                                        <h2>
                                            beIN SPORTS <span class="fw-300"><i>Liste</i></span>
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
                                                        <th>ID</th>
														 <th>beIN SPORTS</th>
                                                        <th>nom</th>
                                                       
                                                        <th>Post</th>
                                                        <th>Proprietaire</th>
                                                        <th>Date création</th>
                                                        <th>Solde</th>
                                                       
                                                        <th>Réf</th>
                                                        <th>Status</th>
                                                     
                                                        <th>Montant</th>
                                                        <th># Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php  while($row=$fichiers->fetch()) { ?>
                                                    <tr>
                                                        <td><?php echo $row['id_fichier']; ?></td>
                                                        <td><?php echo $row['beinsport']; ?></td>
                                                       
                                                        <td><a href="<?php echo $row['chemin']; ?>" target="_blank"><?php echo $row['nom']; ?></a></td>
                                                        <td><?php echo $row['post']; ?></td>
                                                        <td><?php echo $row['nom_user'].' '.$row['prenom_user']; ?></td>
                                                        <td><?php echo $row['created_at']; ?></td>
                                                        <td><span class="badge badge-primary text-wrap"><?php echo $row['solde']; ?></span></td>
                                                      
                                                        <th><?php echo $row['ref']; ?></th>
                                                        <th><?php echo $row['lib']; ?></th>
                                                       
                                                        <th><span class="text-success"><?php echo $row['Montant']; ?> DHS</span></th>

                                                        <td>
                                                            <?php if($row['status']=5) { ?>
                                                         
															   <button type="button" data-toggle="modal" data-target="#detail_modal" onclick="showModalValidationBein(<?php echo htmlspecialchars(json_encode($row)); ?>)" class="btn btn-success btn-pills">

                                                                    Valider

                                                                </button>

                                                                <button type="button" onclick="refuser_bein('<?php echo $row['id_fichier']; ?>')" class="btn btn-danger btn-pills">

                                                                    Refusé

                                                                </button>
															
															<?php } ?>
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

      <?php } ?>