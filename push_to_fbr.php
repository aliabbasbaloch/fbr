<?php
session_start();
require_once __DIR__ . '/check_auth.php';

if ($_ENV['APP_DEBUG'] ?? true) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

require_once __DIR__ . '/api/config.php';
require_once __DIR__ . '/api/FBRClient.php';
require_once __DIR__ . '/lib/PayloadBuilder.php';
require_once __DIR__ . '/db/Database.php';

if (!isset($_GET['invoice_id'])) {
    $_SESSION['error_message'] = 'Invalid invoice ID';
    header('Location: history.php');
    exit;
}

$invoiceId = (int)$_GET['invoice_id'];
$invoice = Database::getInvoiceWithItems($invoiceId);

if (!$invoice) {
    $_SESSION['error_message'] = 'Invoice not found';
    header('Location: history.php');
    exit;
}

if ($invoice['status'] === 'success') {
    $_SESSION['error_message'] = 'Invoice already submitted to FBR';
    header('Location: history.php?invoice_id=' . $invoiceId);
    exit;
}

$formData = [
    'invoiceType' => $invoice['invoice_type'],
    'invoiceDate' => $invoice['invoice_date'],
    'scenarioId' => $invoice['scenario_id'],
    'sellerNTNCNIC' => $invoice['seller_ntn'],
    'sellerBusinessName' => $invoice['seller_name'],
    'sellerProvince' => $invoice['seller_province'],
    'sellerAddress' => $invoice['seller_address'],
    'buyerNTNCNIC' => $invoice['buyer_ntn'],
    'buyerBusinessName' => $invoice['buyer_name'],
    'buyerProvince' => $invoice['buyer_province'],
    'buyerAddress' => $invoice['buyer_address'],
    'buyerRegistrationType' => $invoice['buyer_reg_type'],
    'items' => []
];

foreach ($invoice['items'] as $item) {
    $formData['items'][] = [
        'hsCode' => $item['hs_code'],
        'productDescription' => $item['product_description'],
        'rate' => $item['rate'],
        'uoM' => $item['uom'],
        'quantity' => $item['quantity'],
        'valueSalesExcludingST' => $item['value_excl_st'],
        'salesTaxApplicable' => $item['sales_tax'],
        'totalValues' => $item['total_values'],
        'fixedNotifiedValueOrRetailPrice' => $item['fixed_notified_value'],
        'salesTaxWithheldAtSource' => $item['sales_tax_withheld'],
        'extraTax' => $item['extra_tax'],
        'furtherTax' => $item['further_tax'],
        'fedPayable' => $item['fed_payable'],
        'discount' => $item['discount'],
        'saleType' => $item['sale_type'],
        'sroScheduleNo' => $item['sro_schedule_no'],
        'sroItemSerialNo' => $item['sro_item_serial_no'],
    ];
}

$payloadBuilder = new PayloadBuilder();
$invoicePayload = $payloadBuilder->buildInvoicePayload($formData);

$client = new FBRClient();
$result = $client->postInvoice($invoicePayload, $invoiceId);

if ($result['success']) {
    Database::updateInvoiceStatus($invoiceId, 'success', $result['invoice_number'] ?? null);
    $_SESSION['success_message'] = 'Invoice successfully submitted to FBR!';
} else {
    $status = ($result['http_code'] === 200) ? 'validation_error' : 'http_error';
    Database::updateInvoiceStatus($invoiceId, $status);
    $_SESSION['error_message'] = 'Failed to submit: ' . ($result['error'] ?? 'Unknown error');
}

header('Location: history.php?invoice_id=' . $invoiceId);
exit;
