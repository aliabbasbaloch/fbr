<?php
session_start();
require_once __DIR__ . '/check_auth.php';

if ($_ENV['APP_DEBUG'] ?? true) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

require_once __DIR__ . '/api/config.php';
require_once __DIR__ . '/lib/Validator.php';
require_once __DIR__ . '/lib/PayloadBuilder.php';
require_once __DIR__ . '/db/Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$formData = $_POST;
$validator = new Validator();
$isValid = $validator->validateInvoice($formData);

if (!$isValid) {
    $_SESSION['validation_errors'] = $validator->getErrors();
    $_SESSION['form_data'] = $formData;
    header('Location: index.php');
    exit;
}

$payloadBuilder = new PayloadBuilder();
$invoiceDbData = $payloadBuilder->buildInvoiceDbData($formData);
$invoiceDbData['status'] = 'draft';
$invoiceId = Database::insertInvoice($invoiceDbData);

$itemsDbData = $payloadBuilder->buildItemsDbData($invoiceId, $formData['items']);
foreach ($itemsDbData as $itemData) {
    Database::insertInvoiceItem($itemData);
}

$_SESSION['success_message'] = 'Invoice saved locally. View in history to push to FBR.';
header('Location: history.php?invoice_id=' . $invoiceId);
exit;
