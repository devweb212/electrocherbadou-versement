<?php

function livraison_db()
{
    global $dbHost, $dbName, $dbUser, $dbPass;

    $db = new PDO(
        "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4",
        $dbUser,
        $dbPass,
        array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
    );

    return $db;
}

function livraison_is_admin()
{
    return isset($_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven'])
        && $_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven'] === 'admin';
}

function livraison_h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function livraison_log_ajax_pdo_exception(PDOException $exception, $action, $functionName)
{
    $sqlState = isset($exception->errorInfo[0])
        ? (string)$exception->errorInfo[0]
        : (string)$exception->getCode();
    $record = array(
        'timestamp' => date('c'),
        'action' => (string)$action,
        'function' => (string)$functionName,
        'sqlstate' => $sqlState,
        'message' => $exception->getMessage()
    );
    $logLine = json_encode($record);

    if ($logLine === false) {
        unset($record['message']);
        $record['message_base64'] = base64_encode($exception->getMessage());
        $logLine = json_encode($record);
    }

    if ($logLine === false) {
        error_log('Erreur PDO Livraison; SQLSTATE=' . $sqlState
            . '; action=' . (string)$action
            . '; fonction=' . (string)$functionName
            . '; message(base64)=' . base64_encode($exception->getMessage()));
        return;
    }

    $logDirectory = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'logs';
    if (!is_dir($logDirectory) && !@mkdir($logDirectory, 0700, true) && !is_dir($logDirectory)) {
        error_log('Impossible de créer le journal Livraison; ' . $logLine);
        return;
    }
    @chmod($logDirectory, 0700);

    $logFile = $logDirectory . DIRECTORY_SEPARATOR . 'livraison_ajax.log';
    if (@file_put_contents($logFile, $logLine . PHP_EOL, FILE_APPEND | LOCK_EX) === false) {
        error_log('Impossible d’écrire le journal Livraison; ' . $logLine);
        return;
    }
    @chmod($logFile, 0600);
}

function livraison_secure_random_bytes($length)
{
    if (!is_int($length) || $length < 1) {
        throw new InvalidArgumentException('La longueur aléatoire demandée est invalide.');
    }

    if (function_exists('random_bytes')) {
        return random_bytes($length);
    }

    if (function_exists('openssl_random_pseudo_bytes')) {
        $strong = false;
        $bytes = openssl_random_pseudo_bytes($length, $strong);
        if ($bytes !== false && $strong && strlen($bytes) === $length) {
            return $bytes;
        }
    }

    if (function_exists('mcrypt_create_iv') && defined('MCRYPT_DEV_URANDOM')) {
        $bytes = mcrypt_create_iv($length, MCRYPT_DEV_URANDOM);
        if ($bytes !== false && strlen($bytes) === $length) {
            return $bytes;
        }
    }

    throw new RuntimeException('Aucune source cryptographique sécurisée n’est disponible sur ce serveur.');
}

function livraison_csrf_token()
{
    if (empty($_SESSION['livraison_csrf_token'])) {
        $_SESSION['livraison_csrf_token'] = bin2hex(livraison_secure_random_bytes(32));
    }

    return $_SESSION['livraison_csrf_token'];
}

function livraison_request_id($value)
{
    if (!is_string($value) || !ctype_digit($value) || (int)$value < 1) {
        throw new InvalidArgumentException('Identifiant invalide.');
    }

    return (int)$value;
}

function livraison_normalize_commission_amount($value)
{
    if (!is_string($value)
        || !preg_match('/^\d{1,8}(\.\d{1,2})?$/', $value)) {
        throw new InvalidArgumentException(
            'Saisissez une commission valide, positive ou égale à zéro, avec deux décimales au maximum.'
        );
    }

    $parts = explode('.', $value, 2);
    $whole = ltrim($parts[0], '0');
    if ($whole === '') {
        $whole = '0';
    }
    $fraction = isset($parts[1]) ? $parts[1] : '';

    return $whole . '.' . str_pad($fraction, 2, '0');
}

function livraison_get_countries()
{
    return array(
        'Afghanistan', 'Afrique du Sud', 'Albanie', 'Algérie', 'Allemagne', 'Andorre',
        'Angola', 'Antigua-et-Barbuda', 'Arabie saoudite', 'Argentine', 'Arménie',
        'Australie', 'Autriche', 'Azerbaïdjan', 'Bahamas', 'Bahreïn', 'Bangladesh',
        'Barbade', 'Belgique', 'Belize', 'Bénin', 'Bhoutan', 'Biélorussie',
        'Birmanie (Myanmar)', 'Bolivie', 'Bosnie-Herzégovine', 'Botswana', 'Brésil',
        'Brunei', 'Bulgarie', 'Burkina Faso', 'Burundi', 'Cambodge', 'Cameroun',
        'Canada', 'Cap-Vert', 'Chili', 'Chine', 'Chypre', 'Colombie', 'Comores',
        'République du Congo', 'Corée du Nord', 'Corée du Sud', 'Costa Rica', 'Côte d’Ivoire',
        'Croatie', 'Cuba', 'Danemark', 'Djibouti', 'Dominique', 'Égypte',
        'Émirats arabes unis', 'Équateur', 'Érythrée', 'Espagne', 'Estonie',
        'Eswatini', 'États-Unis', 'Éthiopie', 'Fidji', 'Finlande', 'France', 'Gabon',
        'Gambie', 'Géorgie', 'Ghana', 'Grèce', 'Grenade', 'Guatemala', 'Guinée',
        'Guinée-Bissau', 'Guinée équatoriale', 'Guyana', 'Haïti', 'Honduras',
        'Hongrie', 'Îles Marshall', 'Îles Salomon', 'Inde', 'Indonésie', 'Irak',
        'Iran', 'Irlande', 'Islande', 'Israël', 'Italie', 'Jamaïque', 'Japon',
        'Jordanie', 'Kazakhstan', 'Kenya', 'Kirghizistan', 'Kiribati', 'Kosovo',
        'Koweït', 'Laos', 'Lesotho', 'Lettonie', 'Liban', 'Liberia', 'Libye',
        'Liechtenstein', 'Lituanie', 'Luxembourg', 'Macédoine du Nord', 'Madagascar',
        'Malaisie', 'Malawi', 'Maldives', 'Mali', 'Malte', 'Maroc', 'Maurice',
        'Mauritanie', 'Mexique', 'Micronésie', 'Moldavie', 'Monaco', 'Mongolie',
        'Monténégro', 'Mozambique', 'Namibie', 'Nauru', 'Népal', 'Nicaragua',
        'Niger', 'Nigeria', 'Norvège', 'Nouvelle-Zélande', 'Oman', 'Ouganda',
        'Ouzbékistan', 'Pakistan', 'Palaos', 'Palestine', 'Panama',
        'Papouasie-Nouvelle-Guinée', 'Paraguay', 'Pays-Bas', 'Pérou', 'Philippines',
        'Pologne', 'Portugal', 'Qatar', 'République centrafricaine',
        'République démocratique du Congo', 'République dominicaine',
        'République tchèque', 'Roumanie', 'Royaume-Uni', 'Russie', 'Rwanda',
        'Saint-Christophe-et-Niévès', 'Sainte-Lucie', 'Saint-Marin',
        'Saint-Vincent-et-les-Grenadines', 'El Salvador', 'Samoa',
        'Sao Tomé-et-Principe', 'Sénégal', 'Serbie', 'Seychelles', 'Sierra Leone',
        'Singapour', 'Slovaquie', 'Slovénie', 'Somalie', 'Soudan', 'Soudan du Sud',
        'Sri Lanka', 'Suède', 'Suisse', 'Suriname', 'Syrie', 'Tadjikistan',
        'Taïwan', 'Tanzanie', 'Tchad', 'Thaïlande', 'Timor oriental', 'Togo',
        'Tonga', 'Trinité-et-Tobago', 'Tunisie', 'Turkménistan', 'Turquie',
        'Tuvalu', 'Ukraine', 'Uruguay', 'Vanuatu', 'Vatican', 'Venezuela',
        'Viêt Nam', 'Yémen', 'Zambie', 'Zimbabwe'
    );
}

function livraison_require_transactional_tables(PDO $db)
{
    global $dbName;

    $statement = $db->prepare(
        'SELECT TABLE_NAME, ENGINE FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = :schema
           AND TABLE_NAME IN ("idm_comptes", "transactions", "livraisons", "livraison_transactions")'
    );
    $statement->execute(array('schema' => $dbName));
    $engines = array();
    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $table) {
        $engines[$table['TABLE_NAME']] = strtoupper($table['ENGINE']);
    }

    foreach (array('idm_comptes', 'transactions', 'livraisons', 'livraison_transactions') as $tableName) {
        if (!isset($engines[$tableName]) || $engines[$tableName] !== 'INNODB') {
            throw new RuntimeException(
                'Validation financière désactivée : la table ' . $tableName
                . ' doit être présente et utiliser InnoDB pour garantir l’intégrité.'
            );
        }
    }
}

function livraison_get_shipment($id, $userId, $isAdmin, PDO $db = null)
{
    if ($db === null) {
        $db = livraison_db();
    }

    $sql = 'SELECT l.*, c.nom AS commercial_nom, c.prenom AS commercial_prenom, c.post AS commercial_post,
                   op.status_transactions AS finance_status
            FROM livraisons l
            LEFT JOIN idm_comptes c ON c.id = l.id_commercial
            LEFT JOIN livraison_transactions lt
                ON lt.id_livraison = l.id_livraison AND lt.transaction_role = "operation"
            LEFT JOIN transactions op ON op.id_transaction = lt.id_transaction
            WHERE l.id_livraison = :id';
    $params = array('id' => $id);

    if (!$isAdmin) {
        $sql .= ' AND l.id_commercial = :user_id';
        $params['user_id'] = $userId;
    }

    $statement = $db->prepare($sql);
    $statement->execute($params);

    return $statement->fetch(PDO::FETCH_ASSOC);
}

function livraison_get_shipments($userId, $isAdmin)
{
    $db = livraison_db();
    $sql = 'SELECT l.*, c.nom AS commercial_nom, c.prenom AS commercial_prenom, c.post AS commercial_post,
                   op.status_transactions AS finance_status
            FROM livraisons l
            LEFT JOIN idm_comptes c ON c.id = l.id_commercial
            LEFT JOIN livraison_transactions lt
                ON lt.id_livraison = l.id_livraison AND lt.transaction_role = "operation"
            LEFT JOIN transactions op ON op.id_transaction = lt.id_transaction';
    $params = array();

    if (!$isAdmin) {
        $sql .= ' WHERE l.id_commercial = :user_id';
        $params['user_id'] = $userId;
    }

    $sql .= ' ORDER BY l.created_at DESC, l.id_livraison DESC';
    $statement = $db->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function livraison_status_label($shipment)
{
    if ((int)$shipment['status'] === 5) {
        return 'En attente de validation';
    }

    if ((int)$shipment['status'] === 0) {
        return 'Refusée';
    }

    if ((int)$shipment['finance_status'] === 4) {
        return 'Approuvée - commission en attente';
    }

    if ((int)$shipment['finance_status'] === 3) {
        return 'Terminée';
    }

    return 'Approuvée';
}

function livraison_upload_attachment($file)
{
    if (!isset($file) || !isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Le téléversement du fichier a échoué.');
    }

    if ($file['size'] <= 0 || $file['size'] > 10485760) {
        throw new RuntimeException('Le fichier doit avoir une taille comprise entre 1 octet et 10 Mo.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $extensions = array(
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png'
    );

    if (!isset($extensions[$mime])) {
        throw new RuntimeException('Formats autorisés : PDF, JPG et PNG.');
    }

    $projectRoot = dirname(dirname(dirname(__DIR__)));
    $directory = $projectRoot . DIRECTORY_SEPARATOR . 'uploads'
        . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'livraison';

    if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
        throw new RuntimeException('Le dossier de téléversement est indisponible.');
    }

    $filename = bin2hex(livraison_secure_random_bytes(20)) . '.' . $extensions[$mime];
    $destination = $directory . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Impossible d’enregistrer la pièce jointe.');
    }

    return 'uploads/data/livraison/' . $filename;
}

function livraison_remove_attachment($relativePath)
{
    if (!is_string($relativePath)
        || !preg_match('#^uploads/data/livraison/[a-f0-9]{40}\.(pdf|jpg|png)$#', $relativePath)) {
        return;
    }

    $projectRoot = dirname(dirname(dirname(__DIR__)));
    $path = $projectRoot . DIRECTORY_SEPARATOR
        . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);

    if (is_file($path)) {
        unlink($path);
    }
}

function livraison_attachment_path($id, $userId, $isAdmin)
{
    $db = livraison_db();
    $statement = $db->prepare(
        'SELECT attachment_path FROM livraisons WHERE id_livraison = :id'
        . ($isAdmin ? '' : ' AND id_commercial = :user_id')
    );
    $params = array('id' => $id);
    if (!$isAdmin) {
        $params['user_id'] = $userId;
    }
    $statement->execute($params);
    $relativePath = $statement->fetchColumn();

    if (!is_string($relativePath)
        || !preg_match('#^uploads/data/livraison/[a-f0-9]{40}\.(pdf|jpg|png)$#', $relativePath)) {
        return null;
    }

    $projectRoot = dirname(dirname(dirname(__DIR__)));
    $path = $projectRoot . DIRECTORY_SEPARATOR
        . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
    return is_file($path) ? $path : null;
}

function livraison_save_shipment($data, $file, $userId, $isAdmin)
{
    $requiredFields = array(
        'pays_destination', 'mode', 'nom_prenom', 'telephone', 'adresse',
        'ville', 'date_livraison', 'montant_livraison'
    );
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || !is_string($data[$field])) {
            throw new InvalidArgumentException('Veuillez renseigner correctement tous les champs.');
        }
    }
    $rawId = isset($data['id_livraison']) ? $data['id_livraison'] : '';
    if (!is_string($rawId) || ($rawId !== '' && !ctype_digit($rawId))) {
        throw new InvalidArgumentException('Identifiant de colis invalide.');
    }
    $id = $rawId === '' ? 0 : (int)$rawId;
    $country = trim($data['pays_destination']);
    $mode = $data['mode'];
    $nomPrenom = trim($data['nom_prenom']);
    $telephone = trim($data['telephone']);
    $adresse = trim($data['adresse']);
    $ville = trim($data['ville']);
    if (isset($data['code_postal']) && !is_string($data['code_postal'])) {
        throw new InvalidArgumentException('Le code postal saisi est invalide.');
    }
    $codePostal = isset($data['code_postal']) && is_string($data['code_postal'])
        ? trim($data['code_postal']) : '';
    $date = $data['date_livraison'];
    $amount = $data['montant_livraison'];

    if (!in_array($country, livraison_get_countries(), true)
        || !in_array($mode, array('Livraison à domicile', 'Retrait en agence'), true)
        || $nomPrenom === '' || $telephone === '' || $adresse === '' || $ville === '') {
        throw new InvalidArgumentException('Veuillez renseigner tous les champs obligatoires.');
    }

    if (strlen($nomPrenom) > 190 || strlen($telephone) > 40 || strlen($codePostal) > 20
        || strlen($adresse) > 500 || strlen($ville) > 120) {
        throw new InvalidArgumentException('Un ou plusieurs champs dépassent la longueur autorisée.');
    }

    $dateObject = DateTime::createFromFormat('!Y-m-d', $date);
    if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {
        throw new InvalidArgumentException('La date saisie est invalide.');
    }

    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', (string)$amount)
        || (float)$amount <= 0 || (float)$amount > 99999999.99) {
        throw new InvalidArgumentException('Le montant de livraison doit être supérieur à zéro.');
    }

    $db = livraison_db();
    $newAttachment = livraison_upload_attachment($file);

    try {
        if ($id > 0) {
            $shipment = livraison_get_shipment($id, $userId, $isAdmin, $db);
            if (!$shipment || (int)$shipment['status'] !== 5) {
                throw new RuntimeException('Seuls vos colis en attente peuvent être modifiés.');
            }

            $sql = 'UPDATE livraisons
                    SET pays_destination = :pays_destination, mode = :mode, nom_prenom = :nom_prenom,
                        telephone = :telephone, adresse = :adresse, ville = :ville,
                        code_postal = :code_postal,
                        date_livraison = :date_livraison, montant_livraison = :montant,
                        updated_at = CURRENT_TIMESTAMP';
            $params = array(
                'pays_destination' => $country,
                'mode' => $mode,
                'nom_prenom' => $nomPrenom,
                'telephone' => $telephone,
                'adresse' => $adresse,
                'ville' => $ville,
                'code_postal' => $codePostal === '' ? null : $codePostal,
                'date_livraison' => $date,
                'montant' => number_format((float)$amount, 2, '.', ''),
                'id' => $id
            );

            if ($newAttachment !== null) {
                $sql .= ', attachment_path = :attachment_path';
                $params['attachment_path'] = $newAttachment;
            }

            $sql .= ' WHERE id_livraison = :id AND status = 5';
            if (!$isAdmin) {
                $sql .= ' AND id_commercial = :user_id';
                $params['user_id'] = $userId;
            }

            $statement = $db->prepare($sql);
            $statement->execute($params);

            if ($newAttachment !== null) {
                livraison_remove_attachment($shipment['attachment_path']);
            }

            return $id;
        }

        $reference = 'REL-' . date('Ymd') . '-' . strtoupper(bin2hex(livraison_secure_random_bytes(6)));
        $statement = $db->prepare(
            'INSERT INTO livraisons
                (reference_colis, pos_off, pays_destination, mode, nom_prenom, telephone, adresse, ville,
                 code_postal, attachment_path, date_livraison, montant_livraison, id_commercial, status)
             VALUES
                (:reference, "", :pays_destination, :mode, :nom_prenom, :telephone, :adresse, :ville,
                 :code_postal, :attachment_path, :date_livraison, :montant, :user_id, 5)'
        );
        $statement->execute(array(
            'reference' => $reference,
            'pays_destination' => $country,
            'mode' => $mode,
            'nom_prenom' => $nomPrenom,
            'telephone' => $telephone,
            'adresse' => $adresse,
            'ville' => $ville,
            'code_postal' => $codePostal === '' ? null : $codePostal,
            'attachment_path' => $newAttachment,
            'date_livraison' => $date,
            'montant' => number_format((float)$amount, 2, '.', ''),
            'user_id' => $userId
        ));

        return (int)$db->lastInsertId();
    } catch (Throwable $e) {
        if ($newAttachment !== null) {
            livraison_remove_attachment($newAttachment);
        }

        throw $e;
    }
}

function livraison_reject_shipment($id)
{
    $db = livraison_db();
    $statement = $db->prepare(
        'UPDATE livraisons SET status = 0, updated_at = CURRENT_TIMESTAMP
         WHERE id_livraison = :id AND status = 5'
    );
    $statement->execute(array('id' => $id));

    if ($statement->rowCount() !== 1) {
        throw new RuntimeException('Ce colis a déjà été traité ou est introuvable.');
    }
}

function livraison_validate_shipment($id, $commissionAmount, $adminId)
{
    $commission = livraison_normalize_commission_amount($commissionAmount);
    $db = livraison_db();
    livraison_require_transactional_tables($db);
    $db->beginTransaction();

    try {
        $statement = $db->prepare(
            'SELECT * FROM livraisons WHERE id_livraison = :id FOR UPDATE'
        );
        $statement->execute(array('id' => $id));
        $shipment = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$shipment || (int)$shipment['status'] !== 5) {
            throw new RuntimeException('Ce colis a déjà été traité ou est introuvable.');
        }

        $typeStatement = $db->prepare(
            'SELECT id_type_transaction FROM type_transaction
             WHERE libelle_type_transaction = :label LIMIT 1'
        );
        $typeStatement->execute(array('label' => 'Opération livraison'));
        $operationType = $typeStatement->fetchColumn();
        if ($operationType === false) {
            throw new RuntimeException('Le type de transaction Livraison manque. Appliquez d’abord le SQL approuvé.');
        }

        $accountStatement = $db->prepare(
            'SELECT solde FROM idm_comptes WHERE id = :id FOR UPDATE'
        );
        $accountStatement->execute(array('id' => $shipment['id_commercial']));
        $balance = $accountStatement->fetchColumn();
        if ($balance === false) {
            throw new RuntimeException('Le compte du Commercial est introuvable.');
        }

        $amount = (float)$shipment['montant_livraison'];
        $before = (float)$balance;
        if ($before < $amount) {
            throw new RuntimeException('Solde insuffisant pour valider ce colis.');
        }

        $after = round($before - $amount, 2);
        $updateAccount = $db->prepare(
            'UPDATE idm_comptes SET solde = :balance WHERE id = :id AND solde >= :amount'
        );
        $updateAccount->execute(array(
            'balance' => number_format($after, 2, '.', ''),
            'id' => $shipment['id_commercial'],
            'amount' => number_format($amount, 2, '.', '')
        ));
        if ($updateAccount->rowCount() !== 1) {
            throw new RuntimeException('Le solde a changé. Actualisez puis réessayez.');
        }

        $updateShipment = $db->prepare(
            'UPDATE livraisons
             SET status = 1, commission_amount = :commission,
                 validated_by = :admin_id, validated_at = CURRENT_TIMESTAMP,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id_livraison = :id AND status = 5'
        );
        $updateShipment->execute(array(
            'commission' => $commission,
            'admin_id' => $adminId,
            'id' => $id
        ));
        if ($updateShipment->rowCount() !== 1) {
            throw new RuntimeException('Le statut du colis a changé pendant sa validation.');
        }

        $transaction = $db->prepare(
            'INSERT INTO transactions
                (id_idm_comptes, id_idm_produits, id_fichier_transactions, status_transactions,
                 montant_transactions, calcul_transaction, solde_avant_transactions,
                 solde_apres_transactions, operateur_transactions, commission_aux_moment_transactions,
                 proprietaire_transactions, motif_transactions, id_type_transaction)
             VALUES
                (:account_id, 0, 0, 4, :amount, :commission, :before_balance, :after_balance,
                 99, :commission_record, :owner, :motif, :type_id)'
        );
        $transaction->execute(array(
            'account_id' => $shipment['id_commercial'],
            'amount' => number_format($amount, 2, '.', ''),
            'commission' => $commission,
            'before_balance' => number_format($before, 2, '.', ''),
            'after_balance' => number_format($after, 2, '.', ''),
            'commission_record' => $commission,
            'owner' => $_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven'],
            'motif' => 'Validation Livraison ' . $shipment['reference_colis'],
            'type_id' => $operationType
        ));
        $transactionId = (int)$db->lastInsertId();

        $link = $db->prepare(
            'INSERT INTO livraison_transactions (id_livraison, id_transaction, transaction_role)
             VALUES (:shipment_id, :transaction_id, "operation")'
        );
        $link->execute(array(
            'shipment_id' => $id,
            'transaction_id' => $transactionId
        ));
        $db->commit();
    } catch (Throwable $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }

        throw $e;
    }
}

function livraison_get_transactions_to_validate()
{
    $db = livraison_db();
    $statement = $db->prepare(
        'SELECT l.id_livraison, l.reference_colis, l.mode, l.pays_destination, l.nom_prenom, l.montant_livraison,
                l.commission_amount, l.date_livraison,
                c.nom AS commercial_nom, c.prenom AS commercial_prenom, c.post AS commercial_post,
                t.id_transaction, t.date_transactions, t.status_transactions
         FROM livraison_transactions lt
         INNER JOIN livraisons l ON l.id_livraison = lt.id_livraison
         INNER JOIN transactions t ON t.id_transaction = lt.id_transaction
         LEFT JOIN idm_comptes c ON c.id = l.id_commercial
         WHERE lt.transaction_role = "operation" AND t.status_transactions = 4
         ORDER BY t.date_transactions DESC, t.id_transaction DESC'
    );
    $statement->execute();

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function livraison_validate_commission($shipmentId, $adminId)
{
    $db = livraison_db();
    livraison_require_transactional_tables($db);
    $db->beginTransaction();

    try {
        $statement = $db->prepare(
            'SELECT l.*, lt.id_transaction, t.status_transactions
             FROM livraisons l
             INNER JOIN livraison_transactions lt
                 ON lt.id_livraison = l.id_livraison AND lt.transaction_role = "operation"
             INNER JOIN transactions t ON t.id_transaction = lt.id_transaction
             WHERE l.id_livraison = :id FOR UPDATE'
        );
        $statement->execute(array('id' => $shipmentId));
        $shipment = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$shipment || (int)$shipment['status'] !== 1 || (int)$shipment['status_transactions'] !== 4) {
            throw new RuntimeException('Cette commission a déjà été traitée ou est introuvable.');
        }

        if ($shipment['commission_amount'] === null || $shipment['commission_amount'] === '') {
            throw new RuntimeException('Le montant de commission de ce colis est manquant.');
        }
        $commission = livraison_normalize_commission_amount((string)$shipment['commission_amount']);
        $accountStatement = $db->prepare(
            'SELECT solde FROM idm_comptes WHERE id = :id FOR UPDATE'
        );
        $accountStatement->execute(array('id' => $shipment['id_commercial']));
        $balance = $accountStatement->fetchColumn();
        if ($balance === false) {
            throw new RuntimeException('Le compte du Commercial est introuvable.');
        }

        $before = (float)$balance;
        $after = round($before + (float)$commission, 2);
        $updateAccount = $db->prepare(
            'UPDATE idm_comptes SET solde = :balance WHERE id = :id'
        );
        $updateAccount->execute(array(
            'balance' => number_format($after, 2, '.', ''),
            'id' => $shipment['id_commercial']
        ));

        $updateOperation = $db->prepare(
            'UPDATE transactions SET status_transactions = 3
             WHERE id_transaction = :id AND status_transactions = 4'
        );
        $updateOperation->execute(array('id' => $shipment['id_transaction']));
        if ($updateOperation->rowCount() !== 1) {
            throw new RuntimeException('La transaction a déjà été traitée.');
        }

        $commissionType = $db->prepare(
            'SELECT id_type_transaction FROM type_transaction
             WHERE libelle_type_transaction = "Commission" LIMIT 1'
        );
        $commissionType->execute();
        $typeId = $commissionType->fetchColumn();
        if ($typeId === false) {
            throw new RuntimeException('Le type de transaction Commission est introuvable.');
        }

        $transaction = $db->prepare(
            'INSERT INTO transactions
                (id_idm_comptes, id_idm_produits, id_fichier_transactions, status_transactions,
                 montant_transactions, calcul_transaction, solde_avant_transactions,
                 solde_apres_transactions, operateur_transactions, commission_aux_moment_transactions,
                 proprietaire_transactions, motif_transactions, id_type_transaction)
             VALUES
                (:account_id, 0, 0, 3, :amount, 0, :before_balance, :after_balance,
                 99, :commission_record, :owner, :motif, :type_id)'
        );
        $transaction->execute(array(
            'account_id' => $shipment['id_commercial'],
            'amount' => $commission,
            'before_balance' => number_format($before, 2, '.', ''),
            'after_balance' => number_format($after, 2, '.', ''),
            'commission_record' => $commission,
            'owner' => $_SESSION['staplus_id_user_type_RustPlayerUnderwaterLabsLastUpdateThreven'],
            'motif' => 'Commission Livraison ' . $shipment['reference_colis'],
            'type_id' => $typeId
        ));

        $link = $db->prepare(
            'INSERT INTO livraison_transactions (id_livraison, id_transaction, transaction_role)
             VALUES (:shipment_id, :transaction_id, "commission")'
        );
        $link->execute(array(
            'shipment_id' => $shipmentId,
            'transaction_id' => (int)$db->lastInsertId()
        ));

        $db->commit();
    } catch (Throwable $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }

        throw $e;
    }
}
