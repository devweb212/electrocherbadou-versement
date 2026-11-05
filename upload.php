<?php
require_once __DIR__ . '/templates/inc/functions/database.local.php';

$Montant = isset($_POST['Montant'])?$_POST['Montant']:"";
$date = isset($_POST['date'])?$_POST['date']:"";
$ref = isset($_POST['ref'])?$_POST['ref']:"";
$id_banque = isset($_POST['id_banque'])?$_POST['id_banque']:"";
$idm_comptes_id = isset($_POST['idm_comptes_id'])?$_POST['idm_comptes_id']:"";

if ( 0 < $_FILES['file']['error'] ) {
        echo 'Error: ' . $_FILES['file']['error'] . '<br>';
    }
    else {
        move_uploaded_file($_FILES['file']['tmp_name'], 'uploads/data/' . time().$_FILES['file']['name']);
         	$db = new PDO($dbDsn, $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
		    $statement = $db->prepare("INSERT INTO fichiers(chemin,nom,Montant,date,ref,id_banque,idm_comptes_id) VALUES(:chemin,:nom,:Montant,:date,:ref,:id_banque,:idm_comptes_id)");
		    $statement->execute([
		        'chemin' => 'uploads/data/' .time().$_FILES['file']['name'],
		        'nom' => time().$_FILES['file']['name'],
		        'Montant' => $Montant,
		        'date' => $date,
		        'ref' => $ref,
		        'id_banque' => $id_banque,
		        'idm_comptes_id' => $idm_comptes_id,
		    ]);

    }


?>