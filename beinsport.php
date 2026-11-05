<?php
    require_once('templates/inc/partials/header.php');
    require_once('templates/inc/partials/main.php');
    $beinsport = ajax_getall_beinsport();
    $idm_comptes = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
?>
<?php if($_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven']=="admin"){ ?>
                           
                                    <div class="col-xl-12">
								<div id="panel-1" class="panel">
                                    <div class="panel-hdr">
                                        <h2>
                                            Paramétrage <span class="fw-300"><i>beIN SPORTS</i></span>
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
                                                        <th>beIN SPORTS</th>                                                        <th>Mantant</th>                                                        <th>Commision</th>
                                                        <th style="text-align: right;">
                                                            <button type="button" class="btn btn-success btn-pills" data-toggle="modal" data-target="#detail_modal" onclick="load_add_bein_modal()">Nouveau beIN SPORTS</button>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php  while($row=$beinsport->fetch()) { ?> <?php if($row['statut']>0) { ?>
                                                    <tr>
                                                        <td><?php echo $row['id_b']; ?></td>
                                                        <td><?php echo $row['libelle']; ?></td>                                                        <td><?php echo $row['price']; ?> DH</td>                                                        <td><?php echo $row['commision']; ?>%</td>

                                                        <td>
                                                          
                                                           																														 <button type="button"                                                class="btn btn-danger btn-pills"                                                data-toggle="modal"                                                data-target="#detail_modal"                                                onclick="load_edit_bein_modal_bein('<?php echo $row['id_b']; ?>','<?php echo $row['libelle']; ?>','<?php echo $row['price']; ?>','<?php echo $row['commision']; ?>')">                                            Modifier                                        </button>																				  <button type="button" onclick="desactivee_bein('<?php echo $row['id_b']; ?>')" class="btn btn-warning btn-pills">Supprmer</button>										
                                                        </td>
                                                    </tr>													 <?php } ?>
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

<?php } ?>