<?php
    require_once('templates/inc/partials/header.php');
    require_once('templates/inc/partials/main.php');
    $fichiers = ajax_getallfichiers_current_user_bein();
    $idm_comptes = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
?>

                           
                                    <div class="col-xl-12">
								<div id="panel-1" class="panel">
                                    <div class="panel-hdr">
                                        <h2>
                                            Bein sport <span class="fw-300"><i>Liste</i></span>
                                        </h2>
                                        <div class="panel-toolbar">
                                            <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                                            <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                                            <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
                                        </div>
                                    </div>
                                    <div class="panel-container show">
                                        <div class="panel-content">

                                            <div class="pull-left">
                                                            <button type="button" class="btn btn-success btn-pills" data-toggle="modal" data-target="#detail_modal" onclick="load_add_beinsport_modal()">Nouveau Bein sport</button>
                                            </div>
                                            <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
                                                <thead class="bg-primary-600">
                                                   <tr>
                                                        <th>ID</th>
                                                        <th>Bein Sport</th>                                                        <th>Atachement</th>
                                                        <th>Date création</th>
                                                        <th>Date Reçu</th>
                                                        <th>Réf</th>
                                                        
                                                       
                                                        <th>Montant</th>													
														<th>Status</th>
                                                        <th>
                                                            #
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php  while($row=$fichiers->fetch()) { ?>
													<?php if($row['status'] !=0){ ?>
                                                    <tr>
													<td><?php echo $row['id_fichier']; ?></td>
                                                        <td><?php echo $row['libelle']; ?></td>                                                        
                                                      														 <td><a href="<?php echo $row['chemin']; ?>" target="_blank"><?php echo $row['nom']; ?></a></td>
                                                        <td><?php echo $row['created_at']; ?></td>
                                                        <th><?php echo $row['date']; ?></th>
                                                        <th><?php echo $row['ref']; ?></th>
                                                       
                                                       
                                                        <th><span class="text-success"><?php echo $row['Montant']; ?> DHS</span></th>
															<th><?php echo $row['lib']; ?></th>
                                                        <td>
                                                            <?php if($row['status']!=1) { ?>
                                                            <button type="button" onclick="delete_fichier_bin('<?php echo $row['id_fichier']; ?>')" class="btn btn-warning btn-pills">Supprimer</button>
                                                            <?php } ?>
															
															
															<?php if($row['status'] !=0){ ?>
            <button type="button" data-toggle="modal" data-target="#print_modal" 
			onclick="ajax_print_bein(<?php echo htmlspecialchars($row['id_fichier']); ?>)" 
			class="btn btn-primary"><i class="fa fa-print" aria-hidden="true"></i></button>
															<?php } ?>
                                                        </td>
														  
                                                    </tr>
													
                                                    <?php } ?>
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
<div class="modal fade" id="print_modal" tabindex="-1" role="dialog" aria-hidden="true">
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
      </script>	  	  <style>.swal-overlay-on-top {    z-index: 20000 !important; /* Plus élevé que ton modal */}.swal2-container.swal2-top-end.swal2-fade.swal2-shown {    z-index: 99999999;}.swal2-container.swal2-top-end.swal2-fade.swal2-shown {    z-index:  20000 !important; /*;}</style>