<?php
session_start();
error_reporting(E_ALL);
ini_set("display_errors", 1); 
require_once('templates/inc/functions/functions.php');
if (!is_login()) {
    header("Location: index.php?message=session_expired");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>
            electrocherbadou v2.0.0
        </title>
        <meta name="description" content="Page Titile">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=no, minimal-ui">
        <!-- Call App Mode on ios devices -->
        <meta name="apple-mobile-web-app-capable" content="yes" />
        <!-- Remove Tap Highlight on Windows Phone IE -->
        <meta name="msapplication-tap-highlight" content="no">
        <!-- base css -->
        <link rel="stylesheet" media="screen, print" href="css/vendors.bundle.css">
        <link rel="stylesheet" media="screen, print" href="css/app.bundle.css">
        <!-- Place favicon.ico in the root directory -->
        <link rel="apple-touch-icon" sizes="180x180" href="img/favicon/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="32x32" href="img/favicon/favicon-32x32.png">
        <link rel="mask-icon" href="img/favicon/safari-pinned-tab.svg" color="#5bbad5">
        <link rel="stylesheet" media="screen, print" href="css/miscellaneous/lightgallery/lightgallery.bundle.css">
        <!--<link rel="stylesheet" media="screen, print" href="css/your_styles.css">-->
        <link rel="stylesheet" media="screen, print" href="css/datagrid/datatables/datatables.bundle.css">
        <link rel="stylesheet" media="screen, print" href="css/formplugins/select2/select2.bundle.css">
        <link rel="stylesheet" media="screen, print" href="css/formplugins/bootstrap-daterangepicker/bootstrap-daterangepicker.css">
        <link rel="stylesheet" media="screen, print" href="css/formplugins/bootstrap-datepicker/bootstrap-datepicker.css">
        <link rel="stylesheet" media="screen, print" href="css/notifications/sweetalert2/sweetalert2.bundle.css">
        <link rel="stylesheet" media="screen, print" href="css/formplugins/dropzone/dropzone.css">
        <link rel="stylesheet" media="screen, print" href="css/fa-brands.css">
        <link rel="stylesheet" media="screen, print" href="css/fa-solid.css">
          <link rel="stylesheet" media="screen, print" href="css/style.css">
    </head>
    <body class="mod-bg-1 header-function-fixed blur nav-function-fixed">
     
        <!-- BEGIN Page Wrapper -->
        <div class="page-wrapper">
            <div class="page-inner">
                <!-- BEGIN Left Aside -->
                <aside class="page-sidebar">
                    <div class="page-logo">
                        <a href="index.php" class="page-logo-link press-scale-down d-flex align-items-center position-relative">
                            <img src="img/logo.png" alt="electrocherbadou" aria-roledescription="logo">
                            <span class="page-logo-text mr-1">electrocherbadou</span>
                        </a>
                    </div>
                    <!-- BEGIN PRIMARY NAVIGATION -->
                    <nav id="js-primary-nav" class="primary-nav" role="navigation">
                        <div class="nav-filter">
                            <div class="position-relative">
                                <input type="text" id="nav_filter_input" placeholder="Filter menu" class="form-control" tabindex="0">
                                <a href="#" onclick="return false;" class="btn-primary btn-search-close js-waves-off" data-action="toggle" data-class="list-filter-active" data-target=".page-sidebar">
                                    <i class="fal fa-chevron-up"></i>
                                </a>
                            </div>
                        </div>
                        <div class="info-card">
                            <img src="<?php echo $_SESSION['staplus_id_user_fonction_image']; ?>" class="profile-image rounded-circle" alt="<?php echo $_SESSION['id_ThrevenRustificatedTroller']; ?>">
                            <div class="info-card-text">
                                <a href="#" class="d-flex align-items-center text-white">
                                    <span class="text-truncate text-truncate-sm d-inline-block">
                                        <?php echo $_SESSION['id_ThrevenRustificatedTroller']; ?>
                                    </span>
                                </a>
                                <span class="d-inline-block text-truncate text-truncate-sm"><?php echo $_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven']; ?></span>
                            </div>
                            <img src="img/card-backgrounds/cover-2-lg.png" class="cover" alt="cover">
                            <a href="#" onclick="return false;" class="pull-trigger-btn" data-action="toggle" data-class="list-filter-active" data-target=".page-sidebar" data-focus="nav_filter_input">
                                <i class="fal fa-angle-down"></i>
                            </a>
                        </div>

                        <ul id="js-nav-menu" class="nav-menu">

                                    

                            <li class="nav-title">Electrocherbadou</li>
                            <li>
                                <a href="#" title="UI Components" data-filter-tags="ui components">
                                    <i class="fal fa-indent"></i>
                                    <span class="nav-link-text" data-i18n="nav.ui_components">Gestion</span>
                                </a>
                                <ul>
                                    <?php if($_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven']=="admin"){ ?>
                                    <li>
                                        <a href="gestion_versements.php" title="Choix de chantier" data-filter-tags="Gestion versements">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_alerts">Versements</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="liste_paiement_all.php" title="Demandes" data-filter-tags="Demandes">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_alerts">Paiements</span>
                                        </a>
                                    </li>
									 <li>
                                        <a href="liste_delear_all.php" title="Demandes" data-filter-tags="Demandes">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_alerts">Dealer</span>
                                        </a>
                                    </li>
									
									 <li>
                                        <a href="gestion_bein.php" title="Demandes" data-filter-tags="Demandes">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_alerts">Bein Sport</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="gestion_transactions.php" title="Transactions_admin" data-filter-tags="Transactions_admin">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_tooltips">Transactions</span>
                                        </a>
                                    </li>
                                    <?php }else{ ?>
                                    <li>
                                        <a href="liste_versement.php" title="liste_versement" data-filter-tags="liste_versement">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_tooltips">Versements</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="liste_paiement.php" title="liste_paiement" data-filter-tags="liste_paiement">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_tooltips">Paiements</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="liste_transactions.php" title="Transactions" data-filter-tags="Transactions">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_tooltips">Transactions</span>
                                        </a>
                                    </li>																		 <li>                                        <a href="liste_delear.php" title="Transactions" data-filter-tags="Transactions">                                            <span class="nav-link-text" data-i18n="nav.ui_components_tooltips">Dealer</span>                                        </a>                                    </li>
                                    
                                     <li>                                        <a href="liste_beinsport.php" title="Transactions" data-filter-tags="Transactions">                                            <span class="nav-link-text" data-i18n="nav.ui_components_tooltips">Bein Sport</span>                                        </a>                                    </li>
                                     <?php } ?>
                                </ul>
                            </li>
                            <li>
                                <a href="#" title="RAK EURO LOGISTICS / LIVRAISON" data-filter-tags="rak euro logistics livraison colis">
                                    <i class="fal fa-truck"></i>
                                    <span class="nav-link-text">RAK EURO LOGISTICS / LIVRAISON</span>
                                </a>
                                <ul>
                                    <li>
                                        <a href="gestion_livraison.php" title="Gestion des colis" data-filter-tags="gestion livraison colis">
                                            <span class="nav-link-text">Gestion des colis</span>
                                        </a>
                                    </li>
                                    <?php if($_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven']=="admin"){ ?>
                                    <li>
                                        <a href="list_livraison_to_validate.php" title="Validation Livraison" data-filter-tags="validation livraison">
                                            <span class="nav-link-text">Validation des opérations</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="liste_transactions_livraison_to_validate.php" title="Validation des commissions Livraison" data-filter-tags="commissions livraison">
                                            <span class="nav-link-text">Validation des commissions</span>
                                        </a>
                                    </li>
                                    <?php } ?>
                                </ul>
                            </li>
                            <?php if($_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven']=="admin"){ ?>
                                <li>
                                <a href="#" title="UI Components" data-filter-tags="ui components">
                                    <i class="fal fa-clipboard-check"></i>
                                    <span class="nav-link-text" data-i18n="nav.ui_components">Validations</span>
                                </a>
                                <ul>
                                    
                                    <li>
                                        <a href="Demandes.php" title="Demandes" data-filter-tags="Demandes">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_alerts">Demandes</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="list_versements_to_validate.php" title="Choix de chantier" data-filter-tags="Gestion versements">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_alerts">Versements</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="liste_paiement_to_validate.php" title="Demandes" data-filter-tags="Demandes">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_alerts">Paiements</span>
                                        </a>
                                    </li>
									 <li>
                                        <a href="liste_dealer_to_validate.php" title="Demandes" data-filter-tags="Demandes">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_alerts">Dealer</span>
                                        </a>
                                    </li>
									
									  <li>
                                        <a href="list_bein_to_validate.php" title="Choix de chantier" data-filter-tags="Gestion versements">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_alerts">beIN SPORTS</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="liste_transactions_to_validate.php" title="Commissions" data-filter-tags="Commissions">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_alerts">Commissions</span>
                                        </a>
                                    </li>
                                    
                                </ul>
                            </li>

                            <li>
                                <a href="#" title="UI Components" data-filter-tags="ui components">
                                    <i class="fal fa-wrench"></i>
                                    <span class="nav-link-text" data-i18n="nav.ui_components">Parametrage</span>
                                </a>
                                <ul>
                                    
                                    <li>
                                        <a href="Commissions.php" title="Commissions" data-filter-tags="Commissions">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_alerts">Commissions</span>
                                        </a>
                                    </li>


                                    <li>
                                        <a href="banques.php" title="Banques" data-filter-tags="Banques">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_alerts">Banques</span>
                                        </a>
                                    </li>
                                    
                                     <li>
                                        <a href="dealer.php" title="Dealer" data-filter-tags="Dealer">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_alerts">Operateur</span>
                                        </a>
                                    </li>
                                    
                                     <li>
                <a href="beinsport.php" title="Bein Sport" data-filter-tags="Bein Sport">
                                            <span class="nav-link-text" data-i18n="nav.ui_components_alerts">Bein Sport</span>
                </a>
                                    </li>
                                    
                                </ul>
                            </li>
                            <?php }?>


                        </ul>
                       
                        <div class="filter-message js-filter-message bg-success-600"></div>
                    </nav>
                    
                </aside>
                <!-- END Left Aside -->
                <div class="page-content-wrapper">
                    <!-- BEGIN Page Header -->
                    <header class="page-header" role="banner">
                        <!-- we need this logo when user switches to nav-function-top -->
                        <div class="page-logo">
                            <a href="#" class="page-logo-link press-scale-down d-flex align-items-center position-relative" data-toggle="modal" data-target="#modal-shortcut">
                                <img src="img/logo.png" alt="Pointage" aria-roledescription="logo">
                                <span class="page-logo-text mr-1">Pointage</span>
                                <span class="position-absolute text-white opacity-50 small pos-top pos-right mr-2 mt-n2"></span>
                                <i class="fal fa-angle-down d-inline-block ml-1 fs-lg color-primary-300"></i>
                            </a>
                        </div>
                        <div class="hidden-lg-up">
                            <a href="#" class="header-btn btn press-scale-down waves-effect waves-themed" data-action="toggle" data-class="mobile-nav-on">
                                <i class="ni ni-menu"></i>
                            </a>
                        </div>
                        <div class="hidden-md-down dropdown-icon-menu position-relative">
                            <a href="#" class="header-btn btn js-waves-off" data-action="toggle" data-class="nav-function-hidden" title="Hide Navigation">
                                <i class="ni ni-menu"></i>
                            </a>
                            <ul>
                                <li>
                                    <a href="#" class="btn js-waves-off" data-action="toggle" data-class="nav-function-minify" title="Minify Navigation">
                                        <i class="ni ni-minify-nav"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="btn js-waves-off" data-action="toggle" data-class="nav-function-fixed" title="Lock Navigation">
                                        <i class="ni ni-lock-nav"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="ml-auto d-flex">
                            <!-- activate app search icon (mobile) -->
                            <div class="hidden-sm-up">
                                <a href="#" class="header-icon" data-action="toggle" data-class="mobile-search-on" data-focus="search-field" title="Search">
                                    <i class="fal fa-search"></i>
                                </a>
                            </div>

                            <div>
                                <a href="#" class="header-icon" data-toggle="dropdown" title="You got 0 notifications">
                                    <i class="fal fa-bell"></i>
                                    <!-- <span class="badge badge-icon">11</span> -->
                                </a>
                                <div class="dropdown-menu dropdown-menu-animated dropdown-xl">
                                    <div class="dropdown-header bg-trans-gradient d-flex justify-content-center align-items-center rounded-top mb-2">
                                        <h4 class="m-0 text-center color-white">
                                            0 New
                                            <small class="mb-0 opacity-80">User Notifications</small>
                                        </h4>
                                    </div>
                                    <ul class="nav nav-tabs nav-tabs-clean" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link px-4 fs-md js-waves-on fw-500" data-toggle="tab" href="#tab-messages" data-i18n="drpdwn.messages">Notifications</a>
                                        </li>
                                        <!-- <li class="nav-item">
                                            <a class="nav-link px-4 fs-md js-waves-on fw-500" data-toggle="tab" href="#tab-feeds" data-i18n="drpdwn.feeds">Feeds</a>
                                        </li> -->
                                    </ul>
                                    <div class="tab-content tab-notification">
                                        <div class="tab-pane" id="tab-messages" role="tabpanel">
                                            <div class="custom-scroll h-100">
                                                <ul class="notification">
                                                    <li class="unread">
                                                        <!-- <a href="#" class="d-flex align-items-center">
                                                            <span class="status mr-2">
                                                                <span class="profile-image rounded-circle d-inline-block" style="background-image:url('img/demo/avatars/avatar-c.png')"></span>
                                                            </span>
                                                            <span class="d-flex flex-column flex-1 ml-1">
                                                                <span class="name">electrocherbadou S.A.R.L <span class="badge badge-primary fw-n position-absolute pos-top pos-right mt-1">INFO</span></span>
                                                                <span class="msg-b fs-xs">Hello again and thanks for being part...</span>
                                                              <span class="fs-nano text-muted mt-1">56 seconds ago</span>
                                                            </span>
                                                        </a> -->
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- <div class="tab-pane" id="tab-feeds" role="tabpanel">
                                            <div class="custom-scroll h-100">
                                                <ul class="notification">
                                                    <li class="unread">
                                                        <div class="d-flex align-items-center show-child-on-hover">
                                                            <span class="d-flex flex-column flex-1">
                                                                <span class="name d-flex align-items-center">Administrator <span class="badge badge-success fw-n ml-1">UPDATE</span></span>
                                                                <span class="msg-a fs-sm">
                                                                    System updated to version <strong>1.0.0</strong> <a href="#">(patch notes)</a>
                                                                </span>
                                                                <span class="fs-nano text-muted mt-1">5 mins ago</span>
                                                            </span>
                                                            <div class="show-on-hover-parent position-absolute pos-right pos-bottom p-3">
                                                                <a href="#" class="text-muted" title="delete"><i class="fal fa-trash-alt"></i></a>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div> -->
                                    </div>
                                    <div class="py-2 px-3 bg-faded d-block rounded-bottom text-right border-faded border-bottom-0 border-right-0 border-left-0">
                                        <a href="#" class="fs-xs fw-500 ml-auto">view all notifications</a>
                                    </div>
                                </div>
                            </div>
                            <!-- app user menu -->
                            <div>
                                <a href="#" data-toggle="dropdown" title="w.bentaleb@electrocherbadou.ma" class="header-icon d-flex align-items-center justify-content-center ml-2">
                                    <img src="<?php echo $_SESSION['staplus_id_user_fonction_image']; ?>" class="profile-image rounded-circle" alt="<?php echo $_SESSION['id_ThrevenRustificatedTroller']; ?>">
                                    <!-- you can also add username next to the avatar with the codes below:
									<span class="ml-1 mr-1 text-truncate text-truncate-header hidden-xs-down">Me</span>
									<i class="ni ni-chevron-down hidden-xs-down"></i> -->
                                </a>
                                <div class="dropdown-menu dropdown-menu-animated dropdown-lg">
                                    <div class="dropdown-header bg-trans-gradient d-flex flex-row py-4 rounded-top">
                                        <div class="d-flex flex-row align-items-center mt-1 mb-1 color-white">
                                            <span class="mr-2">
                                                <img src="<?php echo $_SESSION['staplus_id_user_fonction_image']; ?>" class="rounded-circle profile-image" alt="<?php echo $_SESSION['id_ThrevenRustificatedTroller']; ?>">
                                            </span>
                                            <div class="info-card-text">
                                                <div class="fs-lg text-truncate text-truncate-lg"><?php echo $_SESSION['id_ThrevenRustificatedTroller']; ?></div>
                                                <span class="text-truncate text-truncate-md opacity-80"><?php echo $_SESSION['staplus_id_user_dderrrrrrr_xdadded_type_email']; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="dropdown-divider m-0"></div>
                                    <a href="#" class="dropdown-item" data-toggle="modal" data-target=".js-modal-settings">
                                        <span data-i18n="drpdwn.settings">Settings</span>
                                    </a> -->
                                    <?php if($_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven']!=="admin"){ ?>
                                    <div class="dropdown-divider m-0"></div>
                                    <a href="#" class="dropdown-item" data-action="">
                                        <span data-i18n="drpdwn.print">Solde</span>
                                        <i class="float-right text-muted fw-n"><?php echo get_mon_solde(); ?></i>
                                    </a>
                                    <?php } ?>
                                    <div class="dropdown-divider m-0"></div>
                                    <a class="dropdown-item fw-500 pt-3 pb-3" href="logout.php">
                                        <span data-i18n="drpdwn.page-logout">Logout</span>
                                        <span class="float-right fw-n">&commat;electrocherbadou</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </header>
