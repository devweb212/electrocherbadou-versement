<?php 
session_start();
require_once('templates/inc/functions/functions.php');

 if (!is_login()) {
   header("Location: login.php");
}

$action = isset($_POST['action'])?$_POST['action']:"";


//delete_fichier
if ($action=="delete_fichier") {
   $id_fichier = isset($_POST['id_fichier'])?$_POST['id_fichier']:"";
   
   echo delete_fichier($id_fichier);
}

if ($action=="delete_fichier_bein") {
   $id_fichier = isset($_POST['id_fichier'])?$_POST['id_fichier']:"";
   
   echo delete_fichier_bein($id_fichier);
}


if ($action=="load_add_beinsport_modal") {
   require_once("templates/inc/modals/modal_new_beinsport.php");
}


if ($action=="load_add_versement_modal") {
   require_once("templates/inc/modals/modal_new_versement.php");
}

if ($action=="load_add_paiement_modal") {
   require_once("templates/inc/modals/modal_new_paiement.php");
}

if ($action=="load_add_dealer_modal") {
   require_once("templates/inc/modals/modal_new_delear.php");
}


if ($action=="ajax_print_paiement") {
   include("templates/inc/modals/ajax_print_paiement.php");
}

if ($action=="ajax_print_bein") {
   include("templates/inc/modals/ajax_print_bein.php");
}

//valider_fichier
if ($action=="valider_fichier") {
   $id_fichier = isset($_POST['id_fichier'])?$_POST['id_fichier']:"";
   
   echo valider_fichier($id_fichier);
}

//refuser_fichier
if ($action=="refuser_fichier") {
   $id_fichier = isset($_POST['id_fichier'])?$_POST['id_fichier']:"";
   
   echo refuser_fichier($id_fichier);
}

if ($action=="load_add_banque_modal") {
   require_once("templates/inc/modals/modal_new_banque.php");
}


if ($action=="load_add_bein_modal") {
   require_once("templates/inc/modals/modal_new_pricebein.php");
}


if ($action=="load_edit_commision_modal") {
   $id = isset($_POST['id'])?$_POST['id']:"";
   $nom_fr = isset($_POST['nom_fr'])?$_POST['nom_fr']:"";
   require_once("templates/inc/modals/modal_edit_commision.php");
}

if ($action=="load_edit_commision_modal_deal") {
   $id = isset($_POST['id'])?$_POST['id']:"";
   $nom_fr = isset($_POST['nom_fr'])?$_POST['nom_fr']:"";
   require_once("templates/inc/modals/modal_edit_commision_deal.php");
}

if ($action=="load_edit_commision_modal_bein") {
   $id = isset($_POST['id'])?$_POST['id']:"";
   $nom_fr = isset($_POST['nom_fr'])?$_POST['nom_fr']:"";
   require_once("templates/inc/modals/modal_edit_commision_bein.php");
}


if ($action=="load_edit_bein_modal_bein") {
   $id = isset($_POST['id'])?$_POST['id']:"";
   $nom_fr = isset($_POST['nom_fr'])?$_POST['nom_fr']:"";
   $price = isset($_POST['price'])?$_POST['price']:"";
   $commision = isset($_POST['commision'])?$_POST['commision']:"";
   require_once("templates/inc/modals/load_edit_bein_modal_bein.php");
}



// edit_commision
if ($action=="edit_commision") {
   $id = isset($_POST['id'])?$_POST['id']:"";
   $commision = isset($_POST['commision'])?$_POST['commision']:"";
   echo edit_commision($id,$commision);
}

// edit_commision dealer
if ($action=="edit_commision_deal") {
   $id = isset($_POST['id'])?$_POST['id']:"";
   $commision = isset($_POST['commision'])?$_POST['commision']:"";
   echo edit_commision_deal($id,$commision);
}


// edit_commision bein sport
if ($action=="edit_commision_bein") {
   $id = isset($_POST['id'])?$_POST['id']:"";
   $commision = isset($_POST['commision'])?$_POST['commision']:"";
   echo edit_commision_bein($id,$commision);
}

// edit bein sport
if ($action=="edit_bein_bein") {
   $id = isset($_POST['id'])?$_POST['id']:"";
   $commision = isset($_POST['commision'])?$_POST['commision']:"";
   $price = isset($_POST['price'])?$_POST['price']:"";
   $libelle = isset($_POST['libelle'])?$_POST['libelle']:"";
   echo edit_bein_bein($id,$commision,$price,$libelle);
}



// desactivee_banque
// activee_banque
if ($action=="desactivee_banque") {
   $id_banque = isset($_POST['id_banque'])?$_POST['id_banque']:"";
   echo desactivee_banque($id_banque);
}
if ($action=="activee_banque") {
   $id_banque = isset($_POST['id_banque'])?$_POST['id_banque']:"";
   echo activee_banque($id_banque);
}



// ajouter_banque


// desactivee_banque
// activee_banque
if ($action=="desactivee_oper") {
   $id = isset($_POST['id'])?$_POST['id']:"";
   echo desactivee_oper($id);
}

if ($action=="desactivee_operp") {
   $id = isset($_POST['id'])?$_POST['id']:"";
   echo desactivee_operp($id);
}


if ($action=="activee_oper") {
   $id = isset($_POST['id'])?$_POST['id']:"";
   echo activee_oper($id);
}

if ($action=="activee_operp") {
   $id = isset($_POST['id'])?$_POST['id']:"";
   echo activee_operp($id);
}

if ($action=="desactivee_bein") {
   $id = isset($_POST['id'])?$_POST['id']:"";
   echo desactivee_bein($id);
}
if ($action=="activee_bein") {
   $id = isset($_POST['id'])?$_POST['id']:"";
   echo activee_bein($id);
}



// ajouter_banque

if ($action=="ajouter_banque") {
   $libelle = isset($_POST['libelle'])?$_POST['libelle']:"";
   echo ajouter_banque($libelle);
}


// ajouter_banque

if ($action=="ajouter_beinp") {
   $libelle = isset($_POST['libelle'])?$_POST['libelle']:"";
   $price = isset($_POST['price'])?$_POST['price']:"";
   $commision = isset($_POST['commision'])?$_POST['commision']:"";
   echo ajouter_beinp($libelle,$price,$commision);
}

// load_validation_demande_modal
if ($action=="load_validation_demande_modal") {
   $id = isset($_POST['id'])?$_POST['id']:"";
   // $Montant = isset($_POST['Montant'])?$_POST['Montant']:"";
   $commission = isset($_POST['commission'])?$_POST['commission']:"";
   $ref = isset($_POST['ref'])?$_POST['ref']:"";
   require_once("templates/inc/modals/modal_validate_demande.php");
}

// validate demande
// ajax_validate_demande($id,$Montant,$commission)

if ($action=="ajax_validate_demande") {
   $id = isset($_POST['id'])?$_POST['id']:"";
   $Montant = isset($_POST['Montant'])?$_POST['Montant']:"";
   $commission1 = isset($_POST['commission1'])?$_POST['commission1']:"";
   $calcul = isset($_POST['commission'])?$_POST['commission']:"";
   echo ajax_validate_demande($id,$Montant,$commission1,$calcul);
}

// valider_commission
if ($action=="valider_commission") {
   $id_transaction = isset($_POST['id_transaction'])?$_POST['id_transaction']:"";
   
   echo valider_commission($id_transaction);
}

if ($action=="refuser_paiement") {
   $id_paiement = isset($_POST['id_paiement'])?$_POST['id_paiement']:"";
   
   echo refuser_paiement($id_paiement);
}


if ($action=="refuser_bein") {
   $id_paiement = isset($_POST['id_paiement'])?$_POST['id_paiement']:"";
   
   echo refuser_bein($id_paiement);
}



if ($action=="refuser_paiement_deal") {
   $id_paiement = isset($_POST['id_paiement'])?$_POST['id_paiement']:"";
   
   echo refuser_paiement_deal($id_paiement);
}


// enregistrer_paiement
if ($action=="enregistrer_paiement") {

   $type_paiement = isset($_POST['type_paiement'])?$_POST['type_paiement']:"";
   $id_operateur = isset($_POST['id_operateur'])?$_POST['id_operateur']:"";
   $numero_de_ligne_orange = isset($_POST['numero_de_ligne_orange'])?$_POST['numero_de_ligne_orange']:"";
   $rc_orange = isset($_POST['rc_orange'])?$_POST['rc_orange']:"";
   $numero_cin_orange = isset($_POST['numero_cin_orange'])?$_POST['numero_cin_orange']:"";
   $numero_carte_sejour_orange = isset($_POST['numero_carte_sejour_orange'])?$_POST['numero_carte_sejour_orange']:"";
   $numero_passeport_orange = isset($_POST['numero_passeport_orange'])?$_POST['numero_passeport_orange']:"";
   $numero_de_ligne_inwi = isset($_POST['numero_de_ligne_inwi'])?$_POST['numero_de_ligne_inwi']:"";
   $numero_de_telephone_fix_iam = isset($_POST['numero_de_telephone_fix_iam'])?$_POST['numero_de_telephone_fix_iam']:"";
   $numero_de_telephone_mobile_iam = isset($_POST['numero_de_telephone_mobile_iam'])?$_POST['numero_de_telephone_mobile_iam']:"";
   $identifiant_de_paiement_iam = isset($_POST['identifiant_de_paiement_iam'])?$_POST['identifiant_de_paiement_iam']:"";
   $code_fidelio_iam = isset($_POST['code_fidelio_iam'])?$_POST['code_fidelio_iam']:"";
   $id_user = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
   $post_user = $_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven'];
   $date = isset($_POST['date'])?$_POST['date']:"";
   $datee = isset($_POST['datee'])?$_POST['datee']:"";
   
   $montant = isset($_POST['Montant'])?$_POST['Montant']:"";
   
   if($id_operateur=='1'){
				$droitimber=0;
				}
				if($id_operateur=='2'){
				$droitimber=(0.25*$montant)/100;
				$droitimber=number_format($droitimber, 2);
				}
				if($id_operateur=='3'){
				$droitimber=(0.25*$montant)/100;
				$droitimber=number_format($droitimber, 2);
				}



   echo ajax_ajouter_paiement($type_paiement, $id_operateur, $numero_de_ligne_orange, $rc_orange, $numero_cin_orange, $numero_carte_sejour_orange, $numero_passeport_orange, $numero_de_ligne_inwi, $numero_de_telephone_fix_iam, $numero_de_telephone_mobile_iam, $identifiant_de_paiement_iam, $code_fidelio_iam, $id_user, $post_user, $date, $datee, $montant, $droitimber);
}



// enregistrer_dealer
if ($action=="enregistrer_dealer") {


   $id_operateur = isset($_POST['id_operateur'])?$_POST['id_operateur']:"";
   $numero_de_ligne_orange = isset($_POST['numero_de_ligne_orange'])?$_POST['numero_de_ligne_orange']:"";
    $numero_de_ligne_inwi = isset($_POST['numero_de_ligne_inwi'])?$_POST['numero_de_ligne_inwi']:"";
	$numero_de_telephone_iam = isset($_POST['numero_de_telephone_iam'])?$_POST['numero_de_telephone_iam']:"";
	$montant = isset($_POST['Montant'])?$_POST['Montant']:"";
	$date = isset($_POST['date'])?$_POST['date']:"";

   $id_user = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
   $post_user = $_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven'];
 
   echo ajax_ajouter_dealer($id_operateur, $numero_de_ligne_orange,$numero_de_ligne_inwi, $numero_de_telephone_iam,$id_user, $post_user, $date, $montant);
}


//id_user,post_user,type_paiement,id_operateur,numero_de_ligne_orange,rc_orange,numero_cin_orange,numero_carte_sejour_orange,numero_passeport_orange,numero_de_ligne_inwi,numero_de_telephone_fix_iam,numero_de_telephone_mobile_iam,identifiant_de_paiement_iam,code_fidelio_iam

//load_showModalValidationPaiement
if ($action=="load_showModalValidationPaiement") {

   $id_paiement = isset($_POST['id_paiement'])?$_POST['id_paiement']:"";
   $operateur = isset($_POST['operateur'])?$_POST['operateur']:"";
   $type_paiement = isset($_POST['type_paiement'])?$_POST['type_paiement']:"";
   $montant = isset($_POST['montant'])?$_POST['montant']:"";
   $commission = isset($_POST['commission'])?$_POST['commission']:"";
   $post_user = isset($_POST['post_user'])?$_POST['post_user']:"";

   require_once("templates/inc/modals/modal_validate_paiement.php");
}

if ($action=="load_showModalValidationBein") {

   $id_fichier = isset($_POST['id_fichier'])?$_POST['id_fichier']:"";
   $beinsport = isset($_POST['beinsport'])?$_POST['beinsport']:"";
   $montant = isset($_POST['montant'])?$_POST['montant']:"";
   $commission = isset($_POST['commission'])?$_POST['commission']:"";
   $post_user = isset($_POST['post_user'])?$_POST['post_user']:"";

   require_once("templates/inc/modals/modal_validate_bein.php");
}



if ($action=="load_showModalValidationDealer") {

   $id_paiement = isset($_POST['id_paiement'])?$_POST['id_paiement']:"";
   $operateur = isset($_POST['operateur'])?$_POST['operateur']:"";
   $type_paiement = isset($_POST['type_paiement'])?$_POST['type_paiement']:"";
   $montant = isset($_POST['montant'])?$_POST['montant']:"";
   $commission = isset($_POST['commission'])?$_POST['commission']:"";
   $post_user = isset($_POST['post_user'])?$_POST['post_user']:"";

   require_once("templates/inc/modals/modal_validate_delear.php");
}


if ($action=="ajax_validate_paiement") {
   $id_paiement = isset($_POST['id_paiement'])?$_POST['id_paiement']:"";
   $commission = isset($_POST['commission'])?$_POST['commission']:"";

   echo ajax_validate_paiement($id_paiement,$commission);
}

if ($action=="ajax_validate_bein") {
   $id_paiement = isset($_POST['id_paiement'])?$_POST['id_paiement']:"";
   $commission = isset($_POST['commission'])?$_POST['commission']:"";

   echo ajax_validate_bein($id_paiement,$commission);
}


if ($action=="ajax_validate_dealer") {
   $id_paiement = isset($_POST['id_paiement'])?$_POST['id_paiement']:"";
   $commission = isset($_POST['commission'])?$_POST['commission']:"";

   echo ajax_validate_dealer($id_paiement,$commission);
}



if ($action=="printDiv") {
   $id_paiement = isset($_POST['id_paiement'])?$_POST['id_paiement']:"";
		echo printDiv($id_paiement);
}



?>
