<?php
require_once __DIR__ . '/templates/inc/functions/database.local.php';


$date = isset($_POST['date']) ? $_POST['date'] : "";
$ref = isset($_POST['ref']) ? $_POST['ref'] : "";
$id_b = isset($_POST['id_b']) ? $_POST['id_b'] : "";
$idm_comptes_id = isset($_POST['idm_comptes_id']) ? $_POST['idm_comptes_id'] : "";

if(!empty($id_b)){

    $db = new PDO($dbDsn, $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $db->prepare("SELECT price,libelle FROM beinsport WHERE id_b = :id_b");
    $stmt->execute([
        ':id_b' => $id_b
    ]);

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if($result){
        $Montant = $result['price'];  // ✅ hna jbidna price
        $beinsport = $result['libelle'];  // ✅ hna jbidna price
    } else {
        $Montant = 0; // 
        $beinsport = ''; // 
    }
}

if ( 0 < $_FILES['file']['error'] ) {
        echo 'Error: ' . $_FILES['file']['error'] . '<br>';
    }
    else {
        move_uploaded_file($_FILES['file']['tmp_name'], 'uploads/data/' . time().$_FILES['file']['name']);
         	$db = new PDO($dbDsn, $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
		    $statement = $db->prepare("INSERT INTO fichiers_bein(chemin,nom,Montant,date,ref,id_b,idm_comptes_id,beinsport) VALUES(:chemin,:nom,:Montant,:date,:ref,:id_b,:idm_comptes_id,:beinsport)");
		    $statement->execute([
		        'chemin' => 'uploads/data/' .time().$_FILES['file']['name'],
		        'nom' => time().$_FILES['file']['name'],
		        'Montant' => $Montant,
		        'date' => $date,
		        'ref' => $ref,
		        'id_b' => $id_b,
		        'idm_comptes_id' => $idm_comptes_id,
				 'beinsport' => $beinsport,
		    ]);

    }



?>