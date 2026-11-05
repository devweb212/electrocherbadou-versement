/*
RAK EURO LOGISTICS / LIVRAISON - proposed database changes only.
This file is NOT executed automatically.

Schema verification notice:
The checked-in SQL dump does not contain CREATE TABLE statements for
fichiers_bein or beinsport. Its idm_comptes table is MyISAM, while transactions
is InnoDB. Several current PHP references to transactions columns also do not
match that dump. Confirm the live SHOW CREATE TABLE output and take a backup
before approving/executing any statement below.

The account balance is stored in idm_comptes.solde (DECIMAL(10,2)) and will
continue to be used. The existing transactions and type_transaction tables
will also be reused. Delivery-specific shipment data and linkage are separate.
Run the live schema comparison first. The PHP financial handlers explicitly
refuse to run unless all four balance/ledger tables are InnoDB.
*/

/* A. NEW TABLES */

CREATE TABLE `livraisons` (
  `id_livraison` INT(11) NOT NULL AUTO_INCREMENT COMMENT 'Identifiant interne du colis',
  `reference_colis` VARCHAR(32) NOT NULL COMMENT 'Référence colis générée et unique',
  `pays_destination` VARCHAR(100) NOT NULL COMMENT 'Pays de destination sélectionné dans la liste contrôlée des pays en français',
  `mode` ENUM('Livraison à domicile','Retrait en agence') NOT NULL DEFAULT 'Livraison à domicile' COMMENT 'Mode choisi dans la liste fixe de livraison',
  `nom_prenom` VARCHAR(190) NOT NULL COMMENT 'Nom et prénom du destinataire',
  `telephone` VARCHAR(40) NOT NULL COMMENT 'Téléphone du destinataire',
  `adresse` VARCHAR(500) NOT NULL COMMENT 'Adresse de livraison ou retrait',
  `ville` VARCHAR(120) NOT NULL COMMENT 'Ville du destinataire',
  `code_postal` VARCHAR(20) DEFAULT NULL COMMENT 'Code postal saisi manuellement pour la destination',
  `attachment_path` VARCHAR(255) DEFAULT NULL COMMENT 'Chemin relatif du scan joint; aucun chemin public de suivi',
  `date_livraison` DATE NOT NULL COMMENT 'Date saisie pour l’opération de livraison',
  `montant_livraison` DECIMAL(10,2) NOT NULL COMMENT 'Montant saisi par le Commercial et débité à validation',
  `id_commercial` INT(11) NOT NULL COMMENT 'Référence logique vers idm_comptes.id; le compte existant est MyISAM dans le dump',
  `status` TINYINT NOT NULL DEFAULT 5 COMMENT '5 en attente, 1 approuvé, 0 refusé; cohérent avec le flux BEIN observé',
  `commission_amount` DECIMAL(10,2) DEFAULT NULL COMMENT 'Montant saisi manuellement par l’administrateur pour ce colis, en DH',
  `validated_by` INT(11) DEFAULT NULL COMMENT 'Identifiant du compte administrateur validateur',
  `validated_at` DATETIME DEFAULT NULL COMMENT 'Date/heure de validation de l’opération',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Date de création',
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Dernière modification',
  PRIMARY KEY (`id_livraison`),
  UNIQUE KEY `uq_livraisons_reference` (`reference_colis`),
  KEY `idx_livraisons_commercial_status` (`id_commercial`,`status`),
  KEY `idx_livraisons_date` (`date_livraison`),
  KEY `idx_livraisons_status_created` (`status`,`created_at`),
  CONSTRAINT `chk_livraisons_montant` CHECK (`montant_livraison` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Colis RAK EURO LOGISTICS, usage interne uniquement';

CREATE TABLE `livraison_transactions` (
  `id_livraison_transaction` INT(11) NOT NULL AUTO_INCREMENT COMMENT 'Identifiant du lien comptable Livraison',
  `id_livraison` INT(11) NOT NULL COMMENT 'Colis associé',
  `id_transaction` INT(11) NOT NULL COMMENT 'Transaction dans le registre transactions partagé',
  `transaction_role` ENUM('operation','commission') NOT NULL COMMENT 'Distingue débit/transaction en attente du crédit de commission',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Date de création du lien',
  PRIMARY KEY (`id_livraison_transaction`),
  UNIQUE KEY `uq_livraison_transaction_id` (`id_transaction`),
  UNIQUE KEY `uq_livraison_transaction_role` (`id_livraison`,`transaction_role`),
  KEY `idx_livraison_transaction_lookup` (`transaction_role`,`id_livraison`),
  CONSTRAINT `fk_livraison_transactions_shipment` FOREIGN KEY (`id_livraison`) REFERENCES `livraisons` (`id_livraison`) ON DELETE RESTRICT,
  CONSTRAINT `fk_livraison_transactions_transaction` FOREIGN KEY (`id_transaction`) REFERENCES `transactions` (`id_transaction`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Lien explicite pour isoler les transactions Livraison des autres modules';

/* B. REQUIRED CHANGES TO EXISTING TABLES */

/*
Existing installations: the deployment dump does not contain livraisons.
Inspect SHOW CREATE TABLE before execution and run each ADD COLUMN only when
that column is absent. Existing rows remain NULL for newly added fields until
their destination data is confirmed.
*/
ALTER TABLE `livraisons`
  ADD COLUMN `pays_destination` VARCHAR(100) NULL DEFAULT NULL
  COMMENT 'Pays de destination choisi dans la liste contrôlée en français'
  AFTER `reference_colis`;

ALTER TABLE `livraisons`
  ADD COLUMN `code_postal` VARCHAR(20) NULL DEFAULT NULL
  COMMENT 'Code postal saisi manuellement pour la destination'
  AFTER `ville`;

/*
New shipment inserts explicitly write an empty string to the legacy pos_off
column to remain compatible with installations where it is still NOT NULL.
The column and all historical values are retained; no alteration is needed.
*/

/*
Commission is now entered per shipment by an administrator. The application
stores it in livraisons.commission_amount and uses that same value for the
pending operation transaction and subsequent commission credit.
No new column is needed when commission_amount already exists as DECIMAL(10,2).
If a production installation lacks that column, verify SHOW CREATE TABLE first,
then run this statement only once:

ALTER TABLE `livraisons`
  ADD COLUMN `commission_amount` DECIMAL(10,2) NULL DEFAULT NULL
  COMMENT 'Montant saisi manuellement par l’administrateur pour ce colis, en DH';

Existing livraison_configuration / commission_fixed_dh fields, if present,
are legacy data and are intentionally left untouched; the module no longer
reads or writes them. No percentage or global commission value is migrated.
*/

/*
The dump defines idm_comptes as MyISAM. A multi-step balance/transaction update
cannot be rolled back across that table and InnoDB transactions. The financial
handlers use transactions and row locks, so approve this engine conversion only
after verifying the live table and its operational impact.
*/
ALTER TABLE `idm_comptes` ENGINE=InnoDB;

ALTER TABLE `livraisons`
  ADD CONSTRAINT `fk_livraisons_commercial`
    FOREIGN KEY (`id_commercial`) REFERENCES `idm_comptes` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_livraisons_validator`
    FOREIGN KEY (`validated_by`) REFERENCES `idm_comptes` (`id`) ON DELETE RESTRICT;

/*
No columns are added to transactions: delivery linkage is isolated in
livraison_transactions, and only the transaction columns present in the
checked-in transactions definition are used. No BEIN-specific columns or
tables are changed.
*/

/* C. NEW TRANSACTION TYPE RECORD */

/*
The dump lists transaction types 1=Versement, 2=Validation, 3=Commission, but
BEIN PHP also uses type ID 6, which is not present in the dump. Delivery queries
rely on livraison_transactions for isolation; this type label is for display.
The insert is idempotent by label and lets AUTO_INCREMENT allocate its ID.
*/
INSERT INTO `type_transaction` (`libelle_type_transaction`)
SELECT 'Opération livraison'
WHERE NOT EXISTS (
  SELECT 1 FROM `type_transaction`
  WHERE `libelle_type_transaction` = 'Opération livraison'
);

/*
Delivery records reuse the operation status values 5=pending, 1=approved,
0=rejected. A delivery's linked pending transaction uses
transactions.status_transactions=4 (delivery commission pending); this keeps it
out of the existing general transaction validator, which queries status 2.
The delivery commission validator changes that linked record to status 3 when
it credits the commission. This preserves separation without changing the
shared BEIN/general transaction validator.
*/
