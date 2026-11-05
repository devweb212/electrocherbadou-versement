<?php
    require_once('templates/inc/partials/header.php');
    require_once('templates/inc/partials/main.php');
    $idm_cat = ajax_getall_idm_cat();
?>

                           
		                            <div class="col-xl-12">
<?php if($_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven']!=="admin"){ ?>
                        <div class="row">
                            <div class="col-sm-6 col-xl-3">
                                <div class="p-3 bg-primary-300 rounded overflow-hidden position-relative text-white mb-g">
                                    <div class="">
                                        <h3 class="display-4 d-block l-h-n m-0 fw-500">
                                            <?php echo get_mon_solde(); ?> DHS
                                            <small class="m-0 l-h-n">Mon Solde</small>
                                        </h3>
                                    </div>
                                    <i class="fal fa-user position-absolute pos-right pos-bottom opacity-15 mb-n1 mr-n1" style="font-size:6rem"></i>
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="p-3 bg-warning-400 rounded overflow-hidden position-relative text-white mb-g">
                                    <div class="">
                                        <h3 class="display-4 d-block l-h-n m-0 fw-500">
                                            <?php echo get_somme_versement(); ?> DHS
                                            <small class="m-0 l-h-n">Somme des versements</small>
                                        </h3>
                                    </div>
                                    <i class="fal fa-gem position-absolute pos-right pos-bottom opacity-15  mb-n1 mr-n4" style="font-size: 6rem;"></i>
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="p-3 bg-success-200 rounded overflow-hidden position-relative text-white mb-g">
                                    <div class="">
                                        <h3 class="display-4 d-block l-h-n m-0 fw-500">
                                            + <?php echo get_last_versement(); ?> DHS
                                            <small class="m-0 l-h-n">Dérniere versement</small>
                                        </h3>
                                    </div>
                                    <i class="fal fa-lightbulb position-absolute pos-right pos-bottom opacity-15 mb-n5 mr-n6" style="font-size: 8rem;"></i>
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="p-3 bg-info-200 rounded overflow-hidden position-relative text-white mb-g">
                                    <div class="">
                                        <h3 class="display-4 d-block l-h-n m-0 fw-500">
                                            +<?php echo get_sum_commissions_current_user(); ?>
                                            <small class="m-0 l-h-n">Somme de commisions.</small>
                                        </h3>
                                    </div>
                                    <i class="fal fa-globe position-absolute pos-right pos-bottom opacity-15 mb-n1 mr-n4" style="font-size: 6rem;"></i>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6 col-xl-3 order-lg-1 order-xl-1">
                                <!-- profile summary -->
                                <div class="card mb-g rounded-top">
                                    <div class="row no-gutters row-grid">
                                        <div class="col-12">
                                            <div class="d-flex flex-column align-items-center justify-content-center p-4">
                                                <img src="img/userimage.png" class="rounded-circle" alt="">
                                                <h5 class="mb-0 fw-700 text-center mt-3">
                                                    <?php echo $_SESSION['id_ThrevenRustificatedTroller']; ?>
                                                    <small class="text-muted mb-0"><?php echo $_SESSION['staplus_id_user_dderrrrrrr_xdadded_type_email']; ?></small>
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-xl-6 order-lg-3 order-xl-2">
                                <div class="card border mb-g">
                                    <!--<div class="card-body pl-4 pt-4 pr-4 pb-0">
                                        <div class="d-flex flex-column">
                                            <div class="border-0 flex-1 position-relative shadow-top">
                                                <div class="pt-2 pb-1 pr-0 pl-0 rounded-0 position-relative" tabindex="-1">
                                                    <span class="profile-image rounded-circle d-block position-absolute" style="background-image:url('img/userimage.png'); background-size: cover;"></span>
                                                    <div class="pl-5 ml-5">
                                                        <textarea class="form-control border-0 p-0 fs-xl" rows="4" placeholder="Vous avez des questions <?php echo $_SESSION['id_ThrevenRustificatedTroller']; ?> ?"></textarea>
                                                    </div>
                                                </div>
                                            </div> 
                                            <div class="height-8 d-flex flex-row align-items-center flex-wrap flex-shrink-0">
                                                <a href="javascript:void(0);" class="btn btn-icon fs-xl width-1 mr-1 waves-effect waves-themed" data-toggle="tooltip" data-original-title="More options" data-placement="top">
                                                    <i class="fal fa-ellipsis-v-alt color-fusion-300"></i>
                                                </a>
                                                <a href="javascript:void(0);" class="btn btn-icon fs-xl mr-1 waves-effect waves-themed" data-toggle="tooltip" data-original-title="Attach files" data-placement="top">
                                                    <i class="fal fa-paperclip color-fusion-300"></i>
                                                </a>
                                                <a href="javascript:void(0);" class="btn btn-icon fs-xl mr-1 waves-effect waves-themed" data-toggle="tooltip" data-original-title="Insert photo" data-placement="top">
                                                    <i class="fal fa-camera color-fusion-300"></i>
                                                </a>
                                                <button class="btn btn-info shadow-0 ml-auto waves-effect waves-themed">Envoyer</button>
                                            </div>
                                        </div>
                                    </div>-->
                                </div>
                                
                            </div>
                            <div class="col-lg-6 col-xl-3 order-lg-2 order-xl-3">
                                <!-- add : -->
                                <!-- <div class="card mb-2">
                                    <div class="card-body">
                                        <a href="javascript:void(0);" class="d-flex flex-row align-items-center">
                                            <div class="icon-stack display-3 flex-shrink-0">
                                                <i class="fal fa-circle icon-stack-3x opacity-100 color-primary-400"></i>
                                                <i class="fas fa-graduation-cap icon-stack-1x opacity-100 color-primary-500"></i>
                                            </div>
                                            <div class="ml-3">
                                                <strong>
                                                    Qualifications
                                                </strong>
                                                <br>
                                                Qualifications est un test clients
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="card mb-g">
                                    <div class="card-body">
                                        <a href="javascript:void(0);" class="d-flex flex-row align-items-center">
                                            <div class="icon-stack display-3 flex-shrink-0">
                                                <i class="fal fa-circle icon-stack-3x opacity-100 color-warning-400"></i>
                                                <i class="fas fa-handshake icon-stack-1x opacity-100 color-warning-500"></i>
                                            </div>
                                            <div class="ml-3">
                                                <strong>
                                                    Compétences
                                                </strong>
                                                <br>
                                                Gagnez plus de clients potentiels avec des compétences
                                            </div>
                                        </a>
                                    </div>
                                </div>
 -->
                                <div class="card mb-g">
                                    <div class="row row-grid no-gutters">
                                        <div class="col-12">
                                            <div class="p-3">
                                                <h2 class="mb-0 fs-xl">
                                                    Commission courant
                                                </h2>
                                            </div>
                                        </div>
                                        <?php  while($row=$idm_cat->fetch()) { ?>
                                            <?php if($row['nom_fr']=="INWI"){ ?>
                                                <div class="col-12">
                                                    <div class="p-3">
                                                        <h5 class="text-primary">
                                                            INWI
                                                            <small class="mt-0 mb-3 text-muted">
                                                                La Commission est un variable peut être changer par electrocherbadou
                                                            </small>
                                                            <span class="badge badge-primary fw-n position-absolute pos-top pos-right mt-3 mr-3">INWI</span>
                                                        </h5>
                                                        <div class="row fs-b fw-300">
                                                            <div class="col text-left text-primary">
                                                                Commision
                                                            </div>
                                                            <div class="col text-right text-primary">
                                                                <?php echo $row['commision']; ?>%
                                                            </div>
                                                        </div>
                                                        <div class="progress progress-xs d-flex mb-2 mt-1">
                                                            <span class="progress-bar bg-primary-500 progress-bar-striped" role="progressbar" style="width: <?php echo $row['commision']; ?>%" aria-valuenow="<?php echo $row['commision']; ?>" aria-valuemin="0" aria-valuemax="100"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <?php if($row['nom_fr']=="IAM"){ ?>
                                                <div class="col-12">
                                                    <div class="p-3">
                                                        <h5 class="text-info">
                                                            MAROC TELECOM
                                                            <small class="mt-0 mb-3 text-muted">
                                                                La Commission est un variable peut être changer par electrocherbadou
                                                            </small>
                                                            <span class="badge badge-info fw-n position-absolute pos-top pos-right mt-3 mr-3">IAM</span>
                                                        </h5>
                                                        <div class="row fs-b fw-300">
                                                            <div class="col text-left text-info">
                                                                Commision
                                                            </div>
                                                            <div class="col text-right text-info">
                                                                <?php echo $row['commision']; ?>%
                                                            </div>
                                                        </div>
                                                        <div class="progress progress-xs d-flex mb-2 mt-1">
                                                            <span class="progress-bar bg-info-500 progress-bar-striped" role="progressbar" style="width: <?php echo $row['commision']; ?>%" aria-valuenow="<?php echo $row['commision']; ?>" aria-valuemin="0" aria-valuemax="100"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <?php if($row['nom_fr']=="ORANGE"){ ?>
                                                <div class="col-12">
                                                    <div class="p-3">
                                                        <h5 class="text-danger">
                                                            ORANGE
                                                            <small class="mt-0 mb-3 text-muted">
                                                                La Commission est un variable peut être changer par electrocherbadou
                                                            </small>
                                                            <span class="badge badge-danger fw-n position-absolute pos-top pos-right mt-3 mr-3">ORANGE</span>
                                                        </h5>
                                                        <div class="row fs-b fw-300">
                                                            <div class="col text-left text-danger">
                                                                Commision
                                                            </div>
                                                            <div class="col text-right text-danger">
                                                                <?php echo $row['commision']; ?>%
                                                            </div>
                                                        </div>
                                                        <div class="progress progress-xs d-flex mb-2 mt-1">
                                                            <span class="progress-bar bg-danger-500 progress-bar-striped" role="progressbar" style="width: <?php echo $row['commision']; ?>%" aria-valuenow="<?php echo $row['commision']; ?>" aria-valuemin="0" aria-valuemax="100"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>

<?php } ?>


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


