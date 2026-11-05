<?php

require_once __DIR__ . '/database.local.php';

function is_login() {
    // Check if the user session exists
    if (isset($_SESSION['id_ThrevenRustificatedTroller'])) {
        // Check if the session has expired
        if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > $_SESSION['expire_time'])) {
            // Session expired
            session_unset(); // Clear session data
            session_destroy(); // Destroy the session
            return false; // Not logged in
        }

        // Refresh login timestamp for active sessions (optional)
        $_SESSION['login_time'] = time();

        return true; // Logged in
    }

    return false; // Not logged in
}

function Date_Converter($date, $locale = "br") {

    # Exception
    if (is_null($date))
        $date = date("m/d/Y H:i:s");

    # Let's go ahead and get a string date in case we've
    # been given a Unix Time Stamp
    if ($locale == "unix")
        $date = date("m/d/Y H:i:s", $date);

    # Separate Date from Time
    $date = explode(" ", $date);

    if ($locale == "br") {
        # Separate d/m/Y from Date
        $date[0] = explode("/", $date[0]);
        # Rearrange Date into m/d/Y
        $date[0] = $date[0][1] . "/" . $date[0][0] . "/" . $date[0][2];
    }

    # Return date in all formats
        # US
        $Return["datetime"]["us"] = implode(" ", $date);
        $Return["date"]["us"]     = $date[0];

        # Universal
        $Return["time"]           = $date[1];
        $Return["unix_datetime"]  = strtotime($Return["datetime"]["us"]);
        $Return["unix_date"]      = strtotime($Return["date"]["us"]);
        $Return["getdate"]        = getdate($Return["unix_datetime"]);

        # BR
        $Return["datetime"]["br"] = date("d/m/Y H:i:s", $Return["unix_datetime"]);
        $Return["date"]["br"]     = date("d/m/Y", $Return["unix_date"]);

    # Return
    return $Return;

} # End Function


function calculate_date_diff_panne($datetime1,$datetime2){
    $date1=date_create($datetime1);
    $date2=date_create($datetime2);
    $diff=date_diff($date1,$date2);
    $elapsed = $diff->format("%a j %h h %i min %s sec");

    return $elapsed;
}



function login($u,$p){
    global $dbHost, $dbName, $dbUser, $dbPass;
        $pseudo = $u;
        $pseudo_code = md5($p);
        $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass);
            try{
            $stmt = $db->prepare("SELECT * FROM idm_comptes WHERE pseudo=:pseudo AND pseudo_code=:pseudo_code"); 
            $stmt->bindParam("pseudo", $pseudo,PDO::PARAM_STR) ;
            $stmt->bindParam("pseudo_code", $pseudo_code,PDO::PARAM_STR) ;
            $stmt->execute();
            $count=$stmt->rowCount();
            $data=$stmt->fetch(PDO::FETCH_OBJ);
            $db = null;

            if($count) {
                $_SESSION['id_ThrevenRustificatedTroller']=$data->nom.' '.$data->prenom;
                $_SESSION['staplus_id_user_dderrrrrrr_xdadded_type_email']=$data->email;
                $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven']=$data->id;
                $_SESSION['staplus_id_user_type_ddr_solde']=$data->solde;
                $_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven']=$data->post;
                $_SESSION['ShitNeverHappensButiNeedToKnowIfYouAreVIP']=$data->vip;
                // $_SESSION['staplus_id_user_fonction_NashPointage']=$data->fonction;
                $_SESSION['staplus_id_user_fonction_image']="img/userimage.png";
                $_SESSION['user_id'] = $username; // Store user identifier
                $_SESSION['login_time'] = time(); // Store login timestamp
                $_SESSION['expire_time'] = 30 * 60; // Set session duration to 30 minutes (in seconds)
                
                // fonction
                return true;
            }
            else {
                return false;
            } 
        }
        catch(PDOException $e) {
            echo '{"error":{"text":'. $e->getMessage() .'}}';
        }
}



function createDateRangeArray($strDateFrom,$strDateTo)
{

    $aryRange = [];

    $iDateFrom = mktime(1, 0, 0, substr($strDateFrom, 5, 2), substr($strDateFrom, 8, 2), substr($strDateFrom, 0, 4));
    $iDateTo = mktime(1, 0, 0, substr($strDateTo, 5, 2), substr($strDateTo, 8, 2), substr($strDateTo, 0, 4));

    if ($iDateTo >= $iDateFrom) {
        array_push($aryRange, date('Y-m-d', $iDateFrom)); // first entry
        while ($iDateFrom<$iDateTo) {
            $iDateFrom += 86400; // add 24 hours
            array_push($aryRange, date('Y-m-d', $iDateFrom));
        }
    }
    return $aryRange;
}




function dateToFrench($date, $format) 
{
    $english_days = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
    $french_days = array('lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche');
    $english_months = array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
    $french_months = array('janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre');
    return str_replace($english_months, $french_months, str_replace($english_days, $french_days, date($format, strtotime($date) ) ) );
}


function getAge($date) { // Y-m-d format
    $now = explode("-", date('Y-m-d'));
    $dob = explode("-", $date);
    $dif = $now[0] - $dob[0];
    if ($dob[1] > $now[1]) { // birthday month has not hit this year
        $dif -= 1;
    }
    elseif ($dob[1] == $now[1]) { // birthday month is this month, check day
        if ($dob[2] > $now[2]) {
            $dif -= 1;
        }
        elseif ($dob[2] == $now[2]) { // Happy Birthday!
            $dif = $dif." Happy Birthday!";
        };
    };
    return $dif;
}


function ajax_getallfichiers() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT fichiers.*,banques.libelle,status.lib,idm_comptes.nom as nom_user,idm_comptes.prenom as prenom_user,idm_comptes.post,idm_comptes.solde FROM fichiers left join banques on banques.id_banque = fichiers.id_banque left join status on status.id = fichiers.status left join idm_comptes on idm_comptes.id = fichiers.idm_comptes_id");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}


function ajax_getallfichiers_to_validate() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT fichiers.*,banques.libelle,status.lib,idm_comptes.nom as nom_user,idm_comptes.prenom as prenom_user,idm_comptes.post,idm_comptes.solde FROM fichiers left join banques on banques.id_banque = fichiers.id_banque left join status on status.id = fichiers.status left join idm_comptes on idm_comptes.id = fichiers.idm_comptes_id WHERE fichiers.status=5");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}

function ajax_getallfichiers_to_validate_bein() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT fichiers_bein.*,beinsport.libelle,beinsport.commision,status.lib,idm_comptes.nom as nom_user,idm_comptes.prenom as prenom_user,idm_comptes.post,idm_comptes.solde FROM fichiers_bein left join beinsport on beinsport.id_b = fichiers_bein.id_b left join status on status.id = fichiers_bein.status left join idm_comptes on idm_comptes.id = fichiers_bein.idm_comptes_id WHERE fichiers_bein.status=5");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}

function ajax_getallfichiers_bein() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT fichiers_bein.*,beinsport.libelle,beinsport.commision,status.lib,idm_comptes.nom as nom_user,idm_comptes.prenom as prenom_user,idm_comptes.post,idm_comptes.solde FROM fichiers_bein left join beinsport on beinsport.id_b = fichiers_bein.id_b left join status on status.id = fichiers_bein.status left join idm_comptes on idm_comptes.id = fichiers_bein.idm_comptes_id WHERE fichiers_bein.status=1");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}



function ajax_getallfichiers_current_user() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $idm_comptes = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT fichiers.*,banques.libelle,status.lib FROM fichiers left join banques on banques.id_banque = fichiers.id_banque left join status on status.id = fichiers.status WHERE fichiers.idm_comptes_id=:idm_comptes");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute([
        'idm_comptes' => $idm_comptes
    ]);

    return $sql;
}


function ajax_getallfichiers_current_user_bein() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $idm_comptes = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT fichiers_bein.*,beinsport.libelle,status.lib FROM fichiers_bein left join beinsport on beinsport.id_b = fichiers_bein.id_b left join status on status.id = fichiers_bein.status WHERE fichiers_bein.idm_comptes_id=:idm_comptes");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute([
        'idm_comptes' => $idm_comptes
    ]);

    return $sql;
}



function delete_fichier($id_fichier=0) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $file="";


    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT * FROM fichiers WHERE fichiers.id_fichier=:id_fichier");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute([
        'id_fichier' => $id_fichier
    ]);

    while($row=$sql->fetch()) {
        $file=$row['nom'];
    }  


    $file_to_delete = "/versement/uploads/data/".$file;
    // echo $file_to_delete;
    unlink($_SERVER['DOCUMENT_ROOT'] . $file_to_delete);


    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("DELETE FROM fichiers WHERE fichiers.id_fichier=:id_fichier");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute([
        'id_fichier' => $id_fichier
    ]);

    return $file_to_delete;

}



function delete_fichier_bein($id_fichier=0) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $file="";


    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT * FROM fichiers_bein WHERE fichiers_bein.id_fichier=:id_fichier");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute([
        'id_fichier' => $id_fichier
    ]);

    while($row=$sql->fetch()) {
        $file=$row['nom'];
    }  

  $file_to_delete = "/versement/uploads/data/".$file;
    // echo $file_to_delete;
    unlink($_SERVER['DOCUMENT_ROOT'] . $file_to_delete);


    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("DELETE FROM fichiers_bein WHERE fichiers_bein.id_fichier=:id_fichier");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute([
        'id_fichier' => $id_fichier
    ]);

    return $file_to_delete;

}



function ajax_getallidm_comptes() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT * FROM idm_comptes");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}


function ajax_getall_banques() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT * FROM banques");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}


function ajax_getall_beinsport() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT * FROM beinsport order by price asc");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}

function ajax_getall_oper() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT * FROM idm_cat");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}

function ajax_getall_operr() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT * FROM idm_cat");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}

function ajax_getall_banques_active() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT * FROM banques where status=1");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}

function valider_fichier($id_fichier=0) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement = $db->prepare('UPDATE fichiers SET status=1 WHERE id_fichier=:id_fichier');
    $statement->execute([
        'id_fichier' => $id_fichier
    ]);


    $db1 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql1 = $db1->prepare("SELECT * FROM fichiers WHERE id_fichier=:id_fichier");
    $sql1->setFetchMode(PDO::FETCH_ASSOC);
    $sql1->execute([
        'id_fichier' => $id_fichier
    ]);
    $id=0;
    $Montant=0;
    $ref=0;
    while($row=$sql1->fetch()) {
        $id=$row['idm_comptes_id'];
        $Montant=$row['Montant'];
        $ref=$row['ref'];
    }


    $db2 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql2 = $db2->prepare("SELECT * FROM idm_comptes WHERE id=:id");
    $sql2->setFetchMode(PDO::FETCH_ASSOC);
    $sql2->execute([
        'id' => $id
    ]);

    $solde=0;
    while($row=$sql2->fetch()) {
        $solde=$row['solde'];
    }
    $new_solde = $solde+$Montant;

    $db3 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement = $db3->prepare('UPDATE idm_comptes SET solde=:solde WHERE id=:id');
    $statement->execute([
        'id' => $id,
        'solde' => $new_solde
    ]);

    $id_idm_comptes = $id;
    $id_fichier_transactions = $id_fichier;
    $montant_transactions = $Montant;
    $solde_avant_transactions = $solde;
    $solde_apres_transactions = $new_solde;
    $proprietaire_transactions = $_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven'];
    $motif_transactions = "Validation Versement ".$ref;
    $id_type_transaction = 1;
    $status_transactions = 3; //status 3 pas de plus de transaction contraire sauf les annulations

    $db4 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql4 = $db4->prepare("INSERT INTO transactions(id_idm_comptes,id_fichier_transactions,montant_transactions,solde_avant_transactions,solde_apres_transactions,proprietaire_transactions,motif_transactions,id_type_transaction,status_transactions) VALUES(:id_idm_comptes,:id_fichier_transactions,:montant_transactions,:solde_avant_transactions,:solde_apres_transactions,:proprietaire_transactions,:motif_transactions,:id_type_transaction,:status_transactions)");
    $sql4->setFetchMode(PDO::FETCH_ASSOC);
    $sql4->execute([
        'id_idm_comptes' => $id_idm_comptes,
        'id_fichier_transactions' => $id_fichier_transactions,
        'montant_transactions' => $montant_transactions,
        'solde_avant_transactions' => $solde_avant_transactions,
        'solde_apres_transactions' => $solde_apres_transactions,
        'proprietaire_transactions' => $proprietaire_transactions,
        'motif_transactions' => $motif_transactions,
        'id_type_transaction' => $id_type_transaction,
        'status_transactions' => $status_transactions
    ]);
    
    
}

function refuser_fichier($id_fichier=0) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement = $db->prepare('UPDATE fichiers SET status=2 WHERE id_fichier=:id_fichier');
    $statement->execute([
        'id_fichier' => $id_fichier
    ]);
}


function get_mon_solde() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $id = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT * FROM idm_comptes WHERE id=:id");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute([
        'id' => $id
    ]);

    $solde=0;
    while($row=$sql->fetch()) {
        $solde=$row['solde'];
    }

    return $solde;
}

function ajax_getall_idm_deal_with_op($opeer='') {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT * FROM idm_deal WHERE nom_fr='$opeer'");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

 while($row=$sql->fetch()) {
        $commision=$row['commision'];
    }
	
    return $commision;
}




function get_somme_versement() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $idm_comptes_id = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT SUM(fichiers.Montant) as somme FROM fichiers WHERE idm_comptes_id=:idm_comptes_id and fichiers.status=1");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute([
        'idm_comptes_id' => $idm_comptes_id
    ]);

    $somme=0;
    while($row=$sql->fetch()) {
        $somme=$row['somme'];
    }

    return $somme;
}

function get_last_versement() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $idm_comptes_id = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT fichiers.Montant as max FROM fichiers WHERE idm_comptes_id=:idm_comptes_id and fichiers.status=1 and fichiers.date=(select max(date) from fichiers where idm_comptes_id=:idm_comptes_id and fichiers.status=1)");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute([
        'idm_comptes_id' => $idm_comptes_id
    ]);

    $max=0;
    while($row=$sql->fetch()) {
        $max=$row['max'];
    }

    return $max;
}



function ajax_getall_idm_cat() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT * FROM idm_cat where etat=1 ");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}

function ajax_getall_idm_catd() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT * FROM idm_cat where etad=1 ");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}

function ajax_getall_idm_catp() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT * FROM idm_cat where etap=1 ");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}


function ajax_getall_idm_deal() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT * FROM idm_deal");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}


function ajax_getall_idm_bein() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT *
FROM beinsport;
");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}


function edit_commision($id,$commision) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement = $db->prepare('UPDATE idm_cat SET commision=:commision WHERE id=:id');
    $statement->execute([
        'id' => $id,
        'commision' => $commision
    ]);

}

function edit_commision_deal($id,$commision) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement = $db->prepare('UPDATE idm_deal SET commision=:commision WHERE id=:id');
    $statement->execute([
        'id' => $id,
        'commision' => $commision
    ]);

}


function edit_commision_bein($id,$commision) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement = $db->prepare('UPDATE beinsport SET commision=:commision WHERE id_b=:id');
    $statement->execute([
        'id' => $id,
        'commision' => $commision
    ]);

}

function edit_bein_bein($id,$commision,$price,$libelle) {
    global $dbHost, $dbName, $dbUser, $dbPass;

    $db = new PDO(
        "mysql:host=$dbHost;dbname=$dbName",
        $dbUser,
        $dbPass,
        array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8")
    );

    $statement = $db->prepare(
        'UPDATE beinsport 
         SET commision = :commision,
             libelle   = :libelle,
             price     = :price 
         WHERE id_b = :id'
    );

    $statement->execute([
        'id'        => $id,
        'commision' => $commision,
        'price'     => $price,
        'libelle'   => $libelle
    ]);
}



function desactivee_banque($id_banque) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement = $db->prepare('UPDATE banques SET status=0 WHERE id_banque=:id_banque');
    $statement->execute([
        'id_banque' => $id_banque
    ]);
}

function activee_banque($id_banque) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement = $db->prepare('UPDATE banques SET status=1 WHERE id_banque=:id_banque');
    $statement->execute([
        'id_banque' => $id_banque
    ]);
}

function desactivee_oper($id) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement = $db->prepare('UPDATE idm_cat SET etad=0 WHERE id=:id');
    $statement->execute([
        'id' => $id
    ]);
}

function activee_oper($id) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement = $db->prepare('UPDATE idm_cat SET etad=1 WHERE id=:id');
    $statement->execute([
        'id' => $id
    ]);
}


function desactivee_operp($id) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement = $db->prepare('UPDATE idm_cat SET etap=0 WHERE id=:id');
    $statement->execute([
        'id' => $id
    ]);
}

function activee_operp($id) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement = $db->prepare('UPDATE idm_cat SET etap=1 WHERE id=:id');
    $statement->execute([
        'id' => $id
    ]);
}


function desactivee_bein($id) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement = $db->prepare('UPDATE beinsport SET statut=0 WHERE id_b=:id');
    $statement->execute([
        'id' => $id
    ]);
}

function activee_bein($id) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement = $db->prepare('UPDATE beinsport SET statut=1 WHERE id_b=:id');
    $statement->execute([
        'id' => $id
    ]);
}


function ajouter_banque($libelle) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement = $db->prepare('INSERT INTO banques(libelle) VALUES (:libelle)');
    $statement->execute([
        'libelle' => $libelle
    ]);
}


function ajouter_beinp($libelle, $price, $commision) {
    global $dbHost, $dbName, $dbUser, $dbPass;

    $db = new PDO(
        "mysql:host=$dbHost;dbname=$dbName",
        $dbUser,
        $dbPass,
        array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8")
    );

    $statement = $db->prepare('INSERT INTO beinsport (libelle, price,commision,statut) VALUES (:libelle, :price,:commision,1)');
    
    $statement->execute([
        ':libelle' => $libelle,
        ':price'   => $price,
        ':commision'   => $commision
    ]);
}



function ajax_get_all_demandes() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT idm_produits.*,idm_cat.nom_fr as OPERATEUR,idm_cat.commision,idm_sous_cat.nom_fr as NOM_FORFAIT,idm_comptes.post AS pos_,idm_comptes.pseudo as nom_,idm_comptes.solde as solde_ FROM idm_produits LEFT JOIN idm_cat on idm_cat.id = idm_produits.marche LEFT JOIN idm_sous_cat on idm_sous_cat.id = idm_produits.bien LEFT JOIN idm_comptes on idm_comptes.id = idm_produits.par WHERE /*idm_produits.etat=2 AND */idm_produits.action=0 AND idm_produits.desc_mini_fr LIKE 'PO%'");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}


function ajax_validate_demande($id=0,$Montant=0,$commission1=0,$calcul=0) {
    global $dbHost, $dbName, $dbUser, $dbPass;
  

    $db1 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql1 = $db1->prepare("SELECT * FROM idm_produits WHERE id=:id");
    $sql1->setFetchMode(PDO::FETCH_ASSOC);
    $sql1->execute([
        'id' => $id
    ]);
    $idm_comptes_id=0;
    $operateur=0;
    $n_demande=0;
    while($row=$sql1->fetch()) {
        $idm_comptes_id=$row['par'];
        $operateur=$row['marche'];
        $n_demande=$row['desc_mini_fr'];
    }


    $db2 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql2 = $db2->prepare("SELECT * FROM idm_comptes WHERE id=:id");
    $sql2->setFetchMode(PDO::FETCH_ASSOC);
    $sql2->execute([
        'id' => $idm_comptes_id
    ]);

    $solde=0;
    while($row=$sql2->fetch()) {
        $solde=$row['solde'];
    }

    // if($Montant<49){
    //     return "49";
    // }
    if($solde<$Montant){
        return "solde";
    }

    $db0 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement0 = $db0->prepare('UPDATE idm_produits SET action=1 WHERE id=:id');
    $statement0->execute([
        'id' => $id
    ]);

    $new_solde = $solde-$Montant;

    $db3 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement3 = $db3->prepare('UPDATE idm_comptes SET solde=:solde WHERE id=:id');
    $statement3->execute([
        'id' => $idm_comptes_id,
        'solde' => $new_solde
    ]);

    $id_idm_comptes = $idm_comptes_id;
    $id_idm_produits = $id;
    $montant_transactions = $Montant;
    $calcul_transaction = $calcul;
    $solde_avant_transactions = $solde;
    $solde_apres_transactions = $new_solde;
    $operateur_transactions = $operateur;
    $commission_aux_moment_transactions = $commission1;
    $proprietaire_transactions = $_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven'];
    $motif_transactions = "Validation Demande ".$n_demande;
    $id_type_transaction = 2;
    $status_transactions = 2; // il va etre apres la commision de cette validation

    $db4 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql4 = $db4->prepare("INSERT INTO transactions(id_idm_comptes,id_idm_produits,montant_transactions,calcul_transaction,solde_avant_transactions,solde_apres_transactions,operateur_transactions,commission_aux_moment_transactions,proprietaire_transactions,motif_transactions,id_type_transaction,status_transactions) VALUES(:id_idm_comptes,:id_idm_produits,:montant_transactions,:calcul_transaction,:solde_avant_transactions,:solde_apres_transactions,:operateur_transactions,:commission_aux_moment_transactions,:proprietaire_transactions,:motif_transactions,:id_type_transaction,:status_transactions)");
    $sql4->setFetchMode(PDO::FETCH_ASSOC);
    $sql4->execute([
        'id_idm_comptes' => $id_idm_comptes,
        'id_idm_produits' => $id_idm_produits,
        'montant_transactions' => $montant_transactions,
        'calcul_transaction' => $calcul_transaction,
        'solde_avant_transactions' => $solde_avant_transactions,
        'solde_apres_transactions' => $solde_apres_transactions,
        'operateur_transactions' => $operateur_transactions,
        'commission_aux_moment_transactions' => $commission_aux_moment_transactions,
        'proprietaire_transactions' => $proprietaire_transactions,
        'motif_transactions' => $motif_transactions,
        'id_type_transaction' => $id_type_transaction,
        'status_transactions' => $status_transactions
    ]);

}


function ajax_get_all_transactions_current_user() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $id_idm_comptes = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT transactions.*,idm_comptes.post as pos_,idm_produits.desc_mini_fr as ref_,type_transaction.libelle_type_transaction ,fichiers.ref as ref_fichier_,paiement.* FROM transactions LEFT JOIN idm_comptes ON idm_comptes.id = transactions.id_idm_comptes LEFT JOIN idm_produits ON idm_produits.id = transactions.id_idm_produits LEFT JOIN paiement ON paiement.id_paiement = transactions.id_paiement LEFT JOIN type_transaction on type_transaction.id_type_transaction = transactions.id_type_transaction LEFT JOIN fichiers on fichiers.id_fichier = transactions.id_fichier_transactions WHERE transactions.id_idm_comptes=:id_idm_comptes");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute([
        'id_idm_comptes' => $id_idm_comptes
    ]);

    return $sql;
}


function ajax_get_all_transactions() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT transactions.*,idm_comptes.post as pos_,idm_produits.desc_mini_fr as ref_,type_transaction.libelle_type_transaction ,fichiers.ref as ref_fichier_,paiement.* FROM transactions LEFT JOIN idm_comptes ON idm_comptes.id = transactions.id_idm_comptes LEFT JOIN paiement ON paiement.id_paiement = transactions.id_paiement LEFT JOIN idm_produits ON idm_produits.id = transactions.id_idm_produits LEFT JOIN type_transaction on type_transaction.id_type_transaction = transactions.id_type_transaction LEFT JOIN fichiers on fichiers.id_fichier = transactions.id_fichier_transactions");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}


function ajax_get_all_transactions_to_validate() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT transactions.*,idm_comptes.post as pos_,idm_produits.desc_mini_fr as ref_,type_transaction.libelle_type_transaction ,fichiers.ref as ref_fichier_,paiement.* FROM transactions LEFT JOIN idm_comptes ON idm_comptes.id = transactions.id_idm_comptes LEFT JOIN paiement ON paiement.id_paiement = transactions.id_paiement LEFT JOIN idm_produits ON idm_produits.id = transactions.id_idm_produits LEFT JOIN type_transaction on type_transaction.id_type_transaction = transactions.id_type_transaction LEFT JOIN fichiers on fichiers.id_fichier = transactions.id_fichier_transactions WHERE status_transactions=2");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}


function valider_commission($id_transaction=0) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db0 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement0 = $db0->prepare('UPDATE transactions SET status_transactions=3 WHERE id_transaction=:id_transaction');
    $statement0->execute([
        'id_transaction' => $id_transaction
    ]);

    $db1 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql1 = $db1->prepare("SELECT * FROM transactions WHERE id_transaction=:id_transaction");
    $sql1->setFetchMode(PDO::FETCH_ASSOC);
    $sql1->execute([
        'id_transaction' => $id_transaction
    ]);

    $id_idm_comptes=0;
    $id_idm_produits=0;
    $operateur_transactions=0;
    $commission_aux_moment_transactions=0;
    $proprietaire_transactions=0;
    $motif_transactions=0;
    $status_transactions=3; // final
    $id_type_transaction=3;
    $calcul_transaction=0;
    $montant_transactions_total=0;
    $id_type_commission=0;
    $montant_transactions=0;

    $solde_avant_transactions=0;
    $solde_apres_transactions=0;
    $id_type_transaction_to_validate = 0;
    while($row=$sql1->fetch()) {
        $id_idm_comptes = $row['id_idm_comptes'];
        $id_idm_produits = $row['id_idm_comptes'];
        $operateur_transactions = $row['operateur_transactions'];
        $commission_aux_moment_transactions = $row['commission_aux_moment_transactions'];
        $proprietaire_transactions = $_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven'];
        $motif_transactions = "Validation Commission transaction N : ".$row['id_transaction'];
        $montant_transactions_total = $row['montant_transactions'];
        $calcul_transaction = $row['calcul_transaction'];
        $id_type_transaction_to_validate = $row['id_type_transaction'];
    }


    if($id_type_transaction_to_validate=4) {
        $id_type_commission=1;
    }
    


    // $montant_transactions = calcul %


    $montant_transactions = $calcul_transaction;

    $db2 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql2 = $db2->prepare("SELECT * FROM idm_comptes WHERE id=:id");
    $sql2->setFetchMode(PDO::FETCH_ASSOC);
    $sql2->execute([
        'id' => $id_idm_comptes
    ]);

    $solde=0;
    while($row=$sql2->fetch()) {
        $solde=$row['solde'];
    }
    $new_solde = $solde+$montant_transactions;

    $db3 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement3 = $db3->prepare('UPDATE idm_comptes SET solde=:solde WHERE id=:id');
    $statement3->execute([
        'id' => $id_idm_comptes,
        'solde' => $new_solde
    ]);

    $solde_avant_transactions=$solde;
    $solde_apres_transactions=$new_solde;
    

    $db4 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql4 = $db4->prepare("INSERT INTO transactions(id_idm_comptes,id_idm_produits,montant_transactions,solde_avant_transactions,solde_apres_transactions,operateur_transactions,commission_aux_moment_transactions,proprietaire_transactions,motif_transactions,id_type_transaction,status_transactions,id_type_commission) VALUES(:id_idm_comptes,:id_idm_produits,:montant_transactions,:solde_avant_transactions,:solde_apres_transactions,:operateur_transactions,:commission_aux_moment_transactions,:proprietaire_transactions,:motif_transactions,:id_type_transaction,:status_transactions,:id_type_commission)");
    $sql4->setFetchMode(PDO::FETCH_ASSOC);
    $sql4->execute([
        'id_idm_comptes' => $id_idm_comptes,
        'id_idm_produits' => $id_idm_produits,
        'montant_transactions' => $montant_transactions,
        'solde_avant_transactions' => $solde_avant_transactions,
        'solde_apres_transactions' => $solde_apres_transactions,
        'operateur_transactions' => $operateur_transactions,
        'commission_aux_moment_transactions' => $commission_aux_moment_transactions,
        'proprietaire_transactions' => $proprietaire_transactions,
        'motif_transactions' => $motif_transactions,
        'id_type_transaction' => $id_type_transaction,
        'status_transactions' => $status_transactions,
        'id_type_commission' => $id_type_commission
    ]);
}


function refuser_paiement($id_paiement=0) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db0 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement0 = $db0->prepare('UPDATE paiement SET status_paiement=0 WHERE id_paiement=:id_paiement');
    $statement0->execute([
        'id_paiement' => $id_paiement
    ]);
}

function refuser_paiement_deal($id_paiement=0) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db0 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement0 = $db0->prepare('UPDATE dealer SET status_dealer=0 WHERE id=:id_paiement');
    $statement0->execute([
        'id_paiement' => $id_paiement
    ]);
}


	function refuser_bein($id_paiement=0) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db0 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
  // ===== UPDATE fichiers_bein =====
			$statement0 = $db0->prepare('UPDATE fichiers_bein SET status=0 WHERE id_fichier=:id_paiement');
			$statement0->execute([
				'id_paiement' => $id_paiement
			]);

}



function get_sum_commissions_current_user() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $id_idm_comptes = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT SUM(transactions.montant_transactions) as somme FROM transactions WHERE id_idm_comptes=:id_idm_comptes and transactions.id_type_transaction=3");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute([
        'id_idm_comptes' => $id_idm_comptes
    ]);

    $somme=0;
    while($row=$sql->fetch()) {
        $somme=$row['somme'];
    }
		$somme = number_format($somme,2);
    return $somme;
}


function ajax_ajouter_paiement($type_paiement, $id_operateur, $numero_de_ligne_orange, $rc_orange, $numero_cin_orange, $numero_carte_sejour_orange, $numero_passeport_orange, $numero_de_ligne_inwi, $numero_de_telephone_fix_iam, $numero_de_telephone_mobile_iam, $identifiant_de_paiement_iam, $code_fidelio_iam, $id_user, $post_user, $date, $datee, $montant, $droitimber) {
    global $dbHost, $dbName, $dbUser, $dbPass;


    // Filter and sanitize data based on the payment type (using text comparison)
       switch ($type_paiement) {
    case "Orange Particuliers":
        // Only save 'numero_de_ligne_orange', reset other Orange-specific fields
        $rc_orange = "";
        $numero_cin_orange = "";
        $numero_carte_sejour_orange = "";
        $numero_passeport_orange = "";
        $numero_de_ligne_inwi = "";
        $numero_de_telephone_fix_iam = "";
        $numero_de_telephone_mobile_iam = "";
        $identifiant_de_paiement_iam = "";
        $code_fidelio_iam = "";
        break;

    case "Orange Entreprise":
        // Only save 'rc_orange', reset other Orange-specific fields
        $numero_de_ligne_orange = "";
        $numero_cin_orange = "";
        $numero_carte_sejour_orange = "";
        $numero_passeport_orange = "";
        $numero_de_ligne_inwi = "";
        $numero_de_telephone_fix_iam = "";
        $numero_de_telephone_mobile_iam = "";
        $identifiant_de_paiement_iam = "";
        $code_fidelio_iam = "";
        break;

    case (preg_match("/^Paiement Particuliers par/", $type_paiement) ? true : false):
        // Only save the specific identification based on the type
        $numero_de_ligne_orange = "";
        $rc_orange = "";
        $numero_de_ligne_inwi = "";
        $numero_de_telephone_fix_iam = "";
        $numero_de_telephone_mobile_iam = "";
        $identifiant_de_paiement_iam = "";
        $code_fidelio_iam = "";
        if (strpos($type_paiement, "CIN") !== false) {
            $numero_carte_sejour_orange = "";
            $numero_passeport_orange = "";
        } elseif (strpos($type_paiement, "Carte de séjour") !== false) {
            $numero_cin_orange = "";
            $numero_passeport_orange = "";
        } elseif (strpos($type_paiement, "Passeport") !== false) {
            $numero_cin_orange = "";
            $numero_carte_sejour_orange = "";
        }
        break;

    case "Numero de ligne":
        // Only save 'numero_de_ligne_inwi', reset other fields
        $numero_de_ligne_orange = "";
        $rc_orange = "";
        $numero_cin_orange = "";
        $numero_carte_sejour_orange = "";
        $numero_passeport_orange = "";
        $numero_de_telephone_fix_iam = "";
        $numero_de_telephone_mobile_iam = "";
        $identifiant_de_paiement_iam = "";
        $code_fidelio_iam = "";
        break;

    case "Numéro de téléphone fix":
        // Only save 'numero_de_telephone_fix_iam' and 'code_fidelio_iam', reset other IAM fields
        $numero_de_ligne_orange = "";
        $rc_orange = "";
        $numero_cin_orange = "";
        $numero_carte_sejour_orange = "";
        $numero_passeport_orange = "";
        $numero_de_ligne_inwi = "";
        $numero_de_telephone_mobile_iam = "";
        $identifiant_de_paiement_iam = "";
        break;

    case "Numéro de téléphone mobile":
        // Only save 'numero_de_telephone_mobile_iam' and 'code_fidelio_iam', reset other IAM fields
        $numero_de_ligne_orange = "";
        $rc_orange = "";
        $numero_cin_orange = "";
        $numero_carte_sejour_orange = "";
        $numero_passeport_orange = "";
        $numero_de_ligne_inwi = "";
        $numero_de_telephone_fix_iam = "";
        $identifiant_de_paiement_iam = "";
        break;

    case "Identifiant de paiement":
        // Only save 'identifiant_de_paiement_iam', reset other IAM fields
        $numero_de_ligne_orange = "";
        $rc_orange = "";
        $numero_cin_orange = "";
        $numero_carte_sejour_orange = "";
        $numero_passeport_orange = "";
        $numero_de_ligne_inwi = "";
        $numero_de_telephone_fix_iam = "";
        $numero_de_telephone_mobile_iam = "";
        $code_fidelio_iam = "";
        break;

    default:
        // If no valid type_paiement, reset all fields
        $numero_de_ligne_orange = "";
        $rc_orange = "";
        $numero_cin_orange = "";
        $numero_carte_sejour_orange = "";
        $numero_passeport_orange = "";
        $numero_de_ligne_inwi = "";
        $numero_de_telephone_fix_iam = "";
        $numero_de_telephone_mobile_iam = "";
        $identifiant_de_paiement_iam = "";
        $code_fidelio_iam = "";
        break;
    }
    
    try {
        $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass, array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
        
        $statement = $db->prepare('
            INSERT INTO paiement (
                type_paiement, id_operateur, numero_de_ligne_orange, rc_orange, numero_cin_orange, 
                numero_carte_sejour_orange, numero_passeport_orange, numero_de_ligne_inwi, numero_de_telephone_fix_iam, 
                numero_de_telephone_mobile_iam, identifiant_de_paiement_iam, code_fidelio_iam, id_user, post_user, 
                date_paiement, montant, droitimber,datee
            ) VALUES (
                :type_paiement, :id_operateur, :numero_de_ligne_orange, :rc_orange, :numero_cin_orange, 
                :numero_carte_sejour_orange, :numero_passeport_orange, :numero_de_ligne_inwi, :numero_de_telephone_fix_iam, 
                :numero_de_telephone_mobile_iam, :identifiant_de_paiement_iam, :code_fidelio_iam, :id_user, :post_user, 
                :date_paiement, :montant, :droitimber,:datee
            )
        ');
        
        $statement->execute([
            'type_paiement' => $type_paiement,
            'id_operateur' => $id_operateur,
            'numero_de_ligne_orange' => $numero_de_ligne_orange,
            'rc_orange' => $rc_orange,
            'numero_cin_orange' => $numero_cin_orange,
            'numero_carte_sejour_orange' => $numero_carte_sejour_orange,
            'numero_passeport_orange' => $numero_passeport_orange,
            'numero_de_ligne_inwi' => $numero_de_ligne_inwi,
            'numero_de_telephone_fix_iam' => $numero_de_telephone_fix_iam,
            'numero_de_telephone_mobile_iam' => $numero_de_telephone_mobile_iam,
            'identifiant_de_paiement_iam' => $identifiant_de_paiement_iam,
            'code_fidelio_iam' => $code_fidelio_iam,
            'id_user' => $id_user,
            'post_user' => $post_user,
            'date_paiement' => $date,
            'datee' => $datee,
            'montant' => $montant,
			'droitimber' => $droitimber
        ]);
        
        return "Paiement ajouté avec succès.";
    } catch (PDOException $e) {
        return "Erreur lors de l'ajout du paiement : " . $e->getMessage();
    }
}



			function ajax_ajouter_dealer($id_operateur, $numero_de_ligne_orange, $numero_de_ligne_inwi, $numero_de_telephone_iam, $id_user, $post_user, $date, $montant) {
				global $dbHost, $dbName, $dbUser, $dbPass;

				try {
					$db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass, [
						PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
						PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
					]);

					$statement = $db->prepare("
						INSERT INTO dealer (
							id_operateur, 
							numero_de_ligne_orange, 
							numero_de_ligne_inwi, 
							numero_de_telephone_mobile_iam, 
							id_user, 
							post_user, 
							date_paiement, 
							montant
						) VALUES (
							:id_operateur, 
							:numero_de_ligne_orange, 
							:numero_de_ligne_inwi, 
							:numero_de_telephone_iam, 
							:id_user, 
							:post_user, 
							:date_paiement, 
							:montant
						)
					");

					$statement->execute([
						'id_operateur' => $id_operateur,
						'numero_de_ligne_orange' => $numero_de_ligne_orange,
						'numero_de_ligne_inwi' => $numero_de_ligne_inwi,
						'numero_de_telephone_iam' => $numero_de_telephone_iam,
						'id_user' => $id_user,
						'post_user' => $post_user,
						'date_paiement' => $date,
						'montant' => $montant
					]);

					return "Dealer ajouté avec succès.";
				} catch (PDOException $e) {
					return "Erreur lors de l'ajout du dealer : " . $e->getMessage();
				}
			}




	function ajax_getall_paiements_current_user() {
		global $dbHost, $dbName, $dbUser, $dbPass;
		$id_user = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
		$db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
		$sql = $db->prepare("SELECT paiement.*,status.lib as status_,idm_cat.nom_fr FROM paiement left join status on status.id = paiement.status_paiement LEFT JOIN idm_cat on idm_cat.id = paiement.id_operateur WHERE paiement.id_user=:id_user ");
		$sql->setFetchMode(PDO::FETCH_ASSOC);
		$sql->execute([
			'id_user' => $id_user
		]);

		return $sql;
	}


	function ajax_getall_dealer_current_user() {
		global $dbHost, $dbName, $dbUser, $dbPass;
		$id_user = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
		$db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
		$sql = $db->prepare("SELECT dealer.*,status.lib as status_,idm_cat.nom_fr FROM dealer left join status on status.id = dealer.status_dealer LEFT JOIN idm_cat on idm_cat.id = dealer.id_operateur WHERE dealer.id_user=:id_user ");
		$sql->setFetchMode(PDO::FETCH_ASSOC);
		$sql->execute([
			'id_user' => $id_user
		]);

		return $sql;
	}
	
	
		function ajax_getall_dealer() {
		global $dbHost, $dbName, $dbUser, $dbPass;
		$id_user = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
		$db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
		$sql = $db->prepare("SELECT dealer.*,status.lib as status_,idm_cat.nom_fr FROM dealer left join status on status.id = dealer.status_dealer LEFT JOIN idm_cat on idm_cat.id = dealer.id_operateur");
		$sql->setFetchMode(PDO::FETCH_ASSOC);
		$sql->execute();

		return $sql;
	}
	
function ajax_print_paiement($id) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $id_user = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT paiement.*,status.lib as status_,idm_cat.nom_fr FROM paiement left join status on status.id = paiement.status_paiement LEFT JOIN idm_cat on idm_cat.id = paiement.id_operateur WHERE paiement.id_paiement=$id");

    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();
    return $sql;
}


function ajax_print_bein($id) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $id_user = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT fichiers_bein.*,idm_comptes.*, status.lib as status_ FROM fichiers_bein left join status on status.id = fichiers_bein.status left join idm_comptes on idm_comptes.id = fichiers_bein.idm_comptes_id WHERE fichiers_bein.id_fichier=$id");

    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();
    return $sql;
}




function ajax_getall_paiements_to_validate() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT paiement.*,status.lib as status_,idm_cat.nom_fr FROM paiement left join status on status.id = paiement.status_paiement LEFT JOIN idm_cat on idm_cat.id = paiement.id_operateur WHERE paiement.status_paiement=5 ");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}

function ajax_getall_dealer_to_validate() {
		global $dbHost, $dbName, $dbUser, $dbPass;
		$id_user = $_SESSION['staplus_id_user_TrollRustPlayerNamedThreven'];
		$db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
		$sql = $db->prepare("SELECT dealer.*,status.lib as status_,idm_cat.nom_fr FROM dealer left join status on status.id = dealer.status_dealer LEFT JOIN idm_cat on idm_cat.id = dealer.id_operateur  WHERE dealer.status_dealer=5 ");
		$sql->setFetchMode(PDO::FETCH_ASSOC);
		$sql->execute();

		return $sql;
	}
	

function ajax_getall_paiements() {
    global $dbHost, $dbName, $dbUser, $dbPass;
    $db = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql = $db->prepare("SELECT paiement.*,status.lib as status_,idm_cat.nom_fr FROM paiement left join status on status.id = paiement.status_paiement LEFT JOIN idm_cat on idm_cat.id = paiement.id_operateur");
    $sql->setFetchMode(PDO::FETCH_ASSOC);
    $sql->execute();

    return $sql;
}




function ajax_validate_paiement($id_paiement=0,$commission=0) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    

    $db1 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql1 = $db1->prepare("SELECT * FROM paiement WHERE id_paiement=:id_paiement");
    $sql1->setFetchMode(PDO::FETCH_ASSOC);
    $sql1->execute([
        'id_paiement' => $id_paiement
    ]);
    $id_user=0;
    $type_paiement=0;
    $id_operateur=0;
	$droitimber=0;
    $montant=0;
    while($row=$sql1->fetch()) {
        $id_user=$row['id_user'];
        $type_paiement=$row['type_paiement'];
        $id_operateur=$row['id_operateur'];
        $montant=$row['montant'];
        $droitimber=$row['droitimber'];
    }


    $db2 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql2 = $db2->prepare("SELECT * FROM idm_comptes WHERE id=:id");
    $sql2->setFetchMode(PDO::FETCH_ASSOC);
    $sql2->execute([
        'id' => $id_user
    ]);

    $solde=0;
    while($row=$sql2->fetch()) {
        $solde=$row['solde'];
    }

    // if($Montant<49){
    //     return "49";
    // }
    if($solde<$montant){
        return "solde";
    }

    $db0 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement0 = $db0->prepare('UPDATE paiement SET status_paiement=1 WHERE id_paiement=:id_paiement');
    $statement0->execute([
        'id_paiement' => $id_paiement
    ]);


				
	$montanttva= $montant+$droitimber;			
    $new_solde = $solde-$montanttva;
    //$new_solde = $new_solde+$commission;

    $db3 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement3 = $db3->prepare('UPDATE idm_comptes SET solde=:solde WHERE id=:id');
    $statement3->execute([
        'id' => $id_user,
        'solde' => $new_solde
    ]);

    $id_idm_comptes = $id_user;
    $montant_transactions = $montant;
    $calcul_transaction = $commission;
    $solde_avant_transactions = $solde;
    $solde_apres_transactions = $new_solde;
    $operateur_transactions = $id_operateur;
    $commission_aux_moment_transactions = $commission;
    $proprietaire_transactions = $_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven'];
    $motif_transactions = "Validation Paiement ".$type_paiement." N° : ".$id_paiement;
    $id_type_transaction = 4;
    $status_transactions = 2; // il va etre apres la commision de cette validation

		try {
			$db4 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass, [
				PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
				PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION // Activer le mode exception pour PDO
			]);

			$sql4 = $db4->prepare("
				INSERT INTO transactions(
					id_idm_comptes, id_paiement, montant_transactions, calcul_transaction, 
					solde_avant_transactions, solde_apres_transactions, operateur_transactions, 
					commission_aux_moment_transactions, proprietaire_transactions, motif_transactions, 
					id_type_transaction, status_transactions
				) VALUES (
					:id_idm_comptes, :id_paiement, :montant_transactions, :calcul_transaction, 
					:solde_avant_transactions, :solde_apres_transactions, :operateur_transactions, 
					:commission_aux_moment_transactions, :proprietaire_transactions, :motif_transactions, 
					:id_type_transaction, :status_transactions
				)
			");

			$sql4->execute([
				'id_idm_comptes' => $id_idm_comptes,
				'id_paiement' => $id_paiement,
				'montant_transactions' => $montant_transactions,
				'calcul_transaction' => $calcul_transaction,
				'solde_avant_transactions' => $solde_avant_transactions,
				'solde_apres_transactions' => $solde_apres_transactions,
				'operateur_transactions' => $operateur_transactions,
				'commission_aux_moment_transactions' => $commission_aux_moment_transactions,
				'proprietaire_transactions' => $proprietaire_transactions,
				'motif_transactions' => $motif_transactions,
				'id_type_transaction' => $id_type_transaction,
				'status_transactions' => $status_transactions
			]);

			echo "Insertion réussie !";
		} catch (PDOException $e) {
			echo "Erreur : " . $e->getMessage();
		}


echo json_encode(['success' => true, 'message' => 'Paiement validé avec succès.']);
}

		function ajax_validate_bein($id_paiement=0,$commission=0) {

			global $dbHost, $dbName, $dbUser, $dbPass;

			$db1 = new PDO(
				"mysql:host=$dbHost;dbname=$dbName",
				$dbUser,
				$dbPass,
				array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8")
			);

			// ===== SELECT paiement =====
			$sql1 = $db1->prepare("SELECT * FROM fichiers_bein WHERE id_fichier=:id_paiement");
			$sql1->setFetchMode(PDO::FETCH_ASSOC);
			$sql1->execute([
				'id_paiement' => $id_paiement
			]);

			$id_user=0;
			$beinsport=0;
			$montant=0;

			while($row=$sql1->fetch()) {
				$id_user=$row['idm_comptes_id'];
				$beinsport=$row['beinsport'];
				$montant=$row['Montant'];
			}

			if($id_user == 0){
				return json_encode(['success'=>false,'message'=>'Paiement introuvable']);
			}

			// ===== SELECT compte =====
			$sql2 = $db1->prepare("SELECT * FROM idm_comptes WHERE id=:id");
			$sql2->setFetchMode(PDO::FETCH_ASSOC);
			$sql2->execute([
				'id' => $id_user
			]);

			$solde=0;
			while($row=$sql2->fetch()) {
				$solde=$row['solde'];
			}

			if($solde < $montant){
				return json_encode(['success'=>false,'message'=>'Solde insuffisant']);
			}

			// ===== UPDATE fichiers_bein =====
			$statement0 = $db1->prepare('UPDATE fichiers_bein SET status=1 WHERE id_fichier=:id_paiement');
			$statement0->execute([
				'id_paiement' => $id_paiement
			]);

			// ===== UPDATE solde =====
			$new_solde = $solde - $montant;

			$statement3 = $db1->prepare('UPDATE idm_comptes SET solde=:solde WHERE id=:id');
			$statement3->execute([
				'id' => $id_user,
				'solde' => $new_solde
			]);
			  $proprietaire_transactions = $_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven'];
			  $montant_commission = ($montant * $commission) / 100;
			// ===== INSERT transaction =====
			try {

				$sql4 = $db1->prepare("
				INSERT INTO transactions(
					id_idm_comptes,
					id_idm_produits,
					id_fichier_transactions,
					id_paiement,
					montant_transactions,
					calcul_transaction,
					solde_avant_transactions,
					solde_apres_transactions,
					operateur_transactions,
					commission_aux_moment_transactions,
					proprietaire_transactions,
					motif_transactions,
					id_type_transaction,
					id_type_commission,
					status_transactions
				) VALUES (
					:id_idm_comptes,
					:id_idm_produits,
					:id_fichier_transactions,
					:id_paiement,
					:montant_transactions,
					:calcul_transaction,
					:solde_avant_transactions,
					:solde_apres_transactions,
					:operateur_transactions,
					:commission_aux_moment_transactions,
					:proprietaire_transactions,
					:motif_transactions,
					:id_type_transaction,
					:id_type_commission,
					:status_transactions
				)");
				$sql4->execute([
				'id_idm_comptes' => $id_user,
				'id_idm_produits' => 0,
				'id_fichier_transactions' => $id_paiement,
				'id_paiement' => $id_paiement,
				'montant_transactions' => $montant,
				'calcul_transaction' => $montant_commission,
				'solde_avant_transactions' => $solde,
				'solde_apres_transactions' => $new_solde,
				'operateur_transactions' => 99,
				'commission_aux_moment_transactions' => $montant_commission,
				'proprietaire_transactions' => $proprietaire_transactions,
				'motif_transactions' => "Validation Bein Sport ".$beinsport." N° : ".$id_paiement,
				'id_type_transaction' => 6,
				'id_type_commission' => 0,
				'status_transactions' => 2
			]);

			} catch (PDOException $e) {
				return json_encode(['success'=>false,'message'=>$e->getMessage()]);
			}

			return json_encode([
				'success' => true,
				'message' => 'Bein Sport validé avec succès.'
			]);
		}


function ajax_validate_dealer($id_paiement=0,$commission=0) {
    global $dbHost, $dbName, $dbUser, $dbPass;
    


    $db1 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql1 = $db1->prepare("SELECT * FROM dealer WHERE id=:id");
    $sql1->setFetchMode(PDO::FETCH_ASSOC);
    $sql1->execute([
        'id' => $id_paiement
    ]);
    $id_user=0;
    $type_paiement=0;
    $id_operateur=0;
	$droitimber=0;
    $montant=0;
    while($row=$sql1->fetch()) {
        $id_user=$row['id_user'];
        $type_paiement='Dealer';
        $id_operateur=$row['id_operateur'];
        $montant=$row['montant'];
    }


    $db2 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $sql2 = $db2->prepare("SELECT * FROM idm_comptes WHERE id=:id");
    $sql2->setFetchMode(PDO::FETCH_ASSOC);
    $sql2->execute([
        'id' => $id_user
    ]);

    $solde=0;
    while($row=$sql2->fetch()) {
        $solde=$row['solde'];
    }

    // if($Montant<49){
    //     return "49";
    // }
    if($solde<$montant){
        return "solde";
    }

    $db0 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement0 = $db0->prepare('UPDATE dealer SET status_dealer=1 WHERE id=:id');
    $statement0->execute([
        'id' => $id_paiement
    ]);


				
	//$montanttva= $montant+$droitimber;			
    $new_solde = $solde-$montant;
    //$new_solde = $new_solde+$commission;

    $db3 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement3 = $db3->prepare('UPDATE idm_comptes SET solde=:solde WHERE id=:id');
    $statement3->execute([
        'id' => $id_user,
        'solde' => $new_solde
    ]);

    $id_idm_comptes = $id_user;
    $montant_transactions = $montant;
    $calcul_transaction = $commission;
    $solde_avant_transactions = $solde;
    $solde_apres_transactions = $new_solde;
    $operateur_transactions = $id_operateur;
    $commission_aux_moment_transactions = $commission;
    $proprietaire_transactions = $_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven'];
    $motif_transactions = "Validation ".$type_paiement." N° : ".$id_paiement;
    $id_type_transaction = 5;
    $status_transactions = 2; // il va etre apres la commision de cette validation

		try {
			$db4 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass, [
				PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
				PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION // Activer le mode exception pour PDO
			]);

			$sql4 = $db4->prepare("
				INSERT INTO transactions(
					id_idm_comptes, id_paiement, montant_transactions, calcul_transaction, 
					solde_avant_transactions, solde_apres_transactions, operateur_transactions, 
					commission_aux_moment_transactions, proprietaire_transactions, motif_transactions, 
					id_type_transaction, status_transactions
				) VALUES (
					:id_idm_comptes, :id_paiement, :montant_transactions, :calcul_transaction, 
					:solde_avant_transactions, :solde_apres_transactions, :operateur_transactions, 
					:commission_aux_moment_transactions, :proprietaire_transactions, :motif_transactions, 
					:id_type_transaction, :status_transactions
				)
			");

			$sql4->execute([
				'id_idm_comptes' => $id_idm_comptes,
				'id_paiement' => $id_paiement,
				'montant_transactions' => $montant_transactions,
				'calcul_transaction' => $calcul_transaction,
				'solde_avant_transactions' => $solde_avant_transactions,
				'solde_apres_transactions' => $solde_apres_transactions,
				'operateur_transactions' => $operateur_transactions,
				'commission_aux_moment_transactions' => $commission_aux_moment_transactions,
				'proprietaire_transactions' => $proprietaire_transactions,
				'motif_transactions' => $motif_transactions,
				'id_type_transaction' => $id_type_transaction,
				'status_transactions' => $status_transactions
			]);

			echo "Insertion réussie !";
		} catch (PDOException $e) {
			echo "Erreur : " . $e->getMessage();
		}


echo json_encode(['success' => true, 'message' => 'Dealer validé avec succès.']);
}



function printDiv($id_paiement=0) {
    global $dbHost, $dbName, $dbUser, $dbPass;
   $db0 = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    $statement0 = $db0->prepare('UPDATE paiement SET statut_imprimer=1 WHERE id_paiement=:id_paiement');
    $statement0->execute([
        'id_paiement' => $id_paiement
    ]);
 
	echo json_encode(['success' => true, 'message' => 'Paiement imprimer avec succès.']);
}

 ?>
