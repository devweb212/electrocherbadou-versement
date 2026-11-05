<?php
    require_once('templates/inc/partials/header.php');
    require_once('templates/inc/partials/main.php');
    $idm_car = ajax_getall_idm_cat();
    $idm_deal = ajax_getall_idm_deal();
    $idm_bein = ajax_getall_idm_bein();
    $idm_comptes = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
?>

<?php if ($_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven'] == "admin") { ?>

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
                                <th>ID</th>
                                <th>nom</th>
                                <th>Commision</th>
                                <th># Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $idm_car->fetch()) { ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo $row['nom_fr']; ?></td>
                                    <td>
                                        <span class="badge badge-primary text-wrap">
                                            <h5><?php echo $row['commision']; ?> %</h5>
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button"
                                                class="btn btn-danger btn-pills"
                                                data-toggle="modal"
                                                data-target="#detail_modal"
                                                onclick="load_edit_commision_modal('<?php echo $row['id']; ?>','<?php echo $row['nom_fr']; ?>')">
                                            Modifier %
                                        </button>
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

    <!-- PANEL DEALER -->

    <div class="col-xl-12">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>
                    <i>Dealer</i>
                </h2>
                <div class="panel-toolbar">
                    <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                    <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                    <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
                </div>
            </div>

            <div class="panel-container show">
                <div class="panel-content">

                    <table id="dt-basic-examplee" class="table table-bordered table-hover table-striped w-100">
                        <thead class="bg-primary-600">
                            <tr>
                                <th>ID</th>
                                <th>nom</th>
                                <th>Commision</th>
                                <th># Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row1 = $idm_deal->fetch()) { ?>
                                <tr>
                                    <td><?php echo $row1['id']; ?></td>
                                    <td><?php echo $row1['nom_fr']; ?></td>
                                    <td>
                                        <span class="badge badge-primary text-wrap">
                                            <h5><?php echo $row1['commision']; ?> %</h5>
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button"
                                                class="btn btn-danger btn-pills"
                                                data-toggle="modal"
                                                data-target="#detail_modal"
                                                onclick="load_edit_commision_modal_deal('<?php echo $row1['id']; ?>','<?php echo $row1['nom_fr']; ?>')">
                                            Modifier %
                                        </button>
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



    <!-- MODAL -->


  <!-- PANEL Bein Sport -->

    <div class="col-xl-12">
        <div id="panel-2" class="panel">
            <div class="panel-hdr">
                <h2>
                    <i>Bein Sport</i>
                </h2>
                <div class="panel-toolbar">
                    <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                    <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                    <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
                </div>
            </div>

            <div class="panel-container show">
                <div class="panel-content">

                    <table id="dt-basic-examplee" class="table table-bordered table-hover table-striped w-100">
                        <thead class="bg-primary-600">
                            <tr>
                                <th>ID</th>
                                <th>Bein Sport</th>
                                <th>Commision</th>
                                <th># Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row1 = $idm_bein->fetch()) { ?>
							<?php if($row1['statut']>0) { ?>
                                <tr>
                                    <td><?php echo $row1['id_b']; ?></td>
                                    <td><?php echo $row1['libelle']; ?></td>
                                    <td>
                                        <span class="badge badge-primary text-wrap">
                                            <h5><?php echo $row1['commision']; ?> %</h5>
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button"
                                                class="btn btn-danger btn-pills"
                                                data-toggle="modal"
                                                data-target="#detail_modal"
                                                onclick="load_edit_commision_modal_bein('<?php echo $row1['id_b']; ?>','<?php echo $row1['libelle']; ?>')">
                                            Modifier %
                                        </button>
                                    </td>
                                </tr>
								
                            <?php } ?>
                            <?php } ?>
                        </tbody>
                    </table>

                    <br>

                </div>
            </div>
        </div>
    </div>



    <!-- MODAL -->
	
	
    <div class="modal fade" id="detail_modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
            </div>
        </div>
    </div>

    <?php require_once('templates/inc/partials/footer.php'); ?>

    <script type="text/javascript">
        $('#dt-basic-example').dataTable({
            responsive: true,
            order: [[0, 'desc']]
        });

        $('#dt-basic-examplee').dataTable({
            responsive: true,
            order: [[0, 'desc']]
        });
    </script>

<?php } ?>

<?php require_once('templates/inc/partials/footer.php'); ?>