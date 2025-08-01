-- Ajouter la colonne transaction_id à invoice_details
ALTER TABLE `invoice_details`
ADD COLUMN `transaction_id` int(11) NOT NULL AFTER `id`,
ADD FOREIGN KEY (`transaction_id`) REFERENCES `invoice`(`transaction_id`);

-- Migration des données existantes (à exécuter si nécessaire)
UPDATE invoice_details id
JOIN invoice i ON i.invoice_number = id.invoice_number
SET id.transaction_id = i.transaction_id;

-- Supprimer l'ancienne colonne invoice_number de invoice_details
ALTER TABLE `invoice_details`
DROP COLUMN `invoice_number`;
