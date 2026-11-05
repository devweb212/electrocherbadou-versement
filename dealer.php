<?php
    require_once('templates/inc/partials/header.php');
    require_once('templates/inc/partials/main.php');
    $banques = ajax_getall_oper();    $banquess = ajax_getall_operr();
    $idm_comptes = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
?>
<?php if($_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven']=="admin"){ ?>
                           
                                    <div class="col-xl-12">
								<div id="panel-1" class="panel">
                                    <div class="panel-hdr">
                                        <h2>
                                            Paramétrage <span class="fw-300"><i>Dealer</i></span>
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
                                                        <th>Operateur</th>
                                                        <th style="text-align: right;">
                                                            <button type="button" class="btn btn-success btn-pills" data-toggle="modal"></button>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php  while($row=$banques->fetch()) { ?>
                                                    <tr>
                                                        <td><?php echo $row['id']; ?></td>
                                                        <td><?php echo $row['nom_fr']; ?></td>

                                                        <td>
                                                            <?php if($row['etad'] == 0) { ?>
                                                            <button type="button" onclick="activee_oper('<?php echo $row['id']; ?>')" class="btn btn-warning btn-pills">Désactivée</button>
                                                            <?php } ?>
                                                          														   <?php if($row['etad'] == 1) { ?>
                                                            <button type="button" onclick="desactivee_oper('<?php echo $row['id']; ?>')" class="btn btn-success btn-pills">Activée</button>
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
                    										                                    <div class="col-xl-12">								<div id="panel-1" class="panel">                                    <div class="panel-hdr">                                        <h2>                                            Paramétrage <span class="fw-300"><i>Paiements</i></span>                                        </h2>                                        <div class="panel-toolbar">                                            <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>                                            <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>                                            <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>                                        </div>                                    </div>                                    <div class="panel-container show">                                        <div class="panel-content">                                            <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">                                                <thead class="bg-primary-600">                                                   <tr>                                                        <th>ID</th>                                                        <th>Operateur</th>                                                        <th style="text-align: right;">                                                            <button type="button" class="btn btn-success btn-pills" data-toggle="modal"></button>                                                        </th>                                                    </tr>                                                </thead>                                                <tbody>                                                    <?php  while($row=$banquess->fetch()) { ?>                                                    <tr>                                                        <td><?php echo $row['id']; ?></td>                                                        <td><?php echo $row['nom_fr']; ?></td>                                                        <td>                                                           															<?php if($row['etap'] == 0) { ?>                                                            <button type="button" onclick="activee_operp('<?php echo $row['id']; ?>')" class="btn btn-warning btn-pills">Désactivée</button>                                                            <?php } ?>                                                           															<?php if($row['etap'] == 1) { ?>                                                            <button type="button" onclick="desactivee_operp('<?php echo $row['id']; ?>')" class="btn btn-success btn-pills">Activée</button>                                                            <?php } ?>                                                        </td>                                                    </tr>                                                    <?php } ?>                                                </tbody>                                            </table>                                            <br>                                        </div>                                    </div>                                </div>                                    </div>									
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