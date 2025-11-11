<?php
require_once '../../includes/db-config.php';
require_once '../../includes/functions.php';

$transaction_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$transaction = getTransactionById($transaction_id);

if (!$transaction) {
    header('Location: index.php?error=not_found');
    exit;
}

if (deleteTransaction($transaction_id)) {
    header('Location: index.php?msg=deleted');
} else {
    header('Location: index.php?error=delete_failed');
}
exit;
?>
