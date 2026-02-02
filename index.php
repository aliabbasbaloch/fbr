<?php

session_start();
require_once __DIR__ . '/check_auth.php';

if ($_ENV['APP_DEBUG'] ?? true) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Load dependencies
require_once __DIR__ . '/api/config.php';
require_once __DIR__ . '/api/FBRClient.php';
require_once __DIR__ . '/db/Database.php';

// Initialize variables
$errors = [];
$formData = $_SESSION['form_data'] ?? [];
$provinces = [];
$uomList = [];

// Clear session form data after retrieving
if (isset($_SESSION['form_data'])) {
    unset($_SESSION['form_data']);
}

// Fetch reference data from FBR
$client = new FBRClient();

// Get provinces
try {
    $provincesResponse = $client->getProvinces();
    if ($provincesResponse['success'] && isset($provincesResponse['data'])) {
        // Extract province names from response
        if (is_array($provincesResponse['data'])) {
            $provinces = array_column($provincesResponse['data'], 'provinceName');
        }
    }
} catch (Exception $e) {
    error_log("Failed to fetch provinces: " . $e->getMessage());
}

// Fallback provinces if API fails
if (empty($provinces)) {
    $provinces = [
        'Islamabad Capital Territory',
        'Punjab',
        'Sindh',
        'Khyber Pakhtunkhwa',
        'Balochistan',
        'Azad Jammu & Kashmir',
        'Gilgit-Baltistan'
    ];
}

// Get UOM list
try {
    $uomResponse = $client->getUOMList();
    if ($uomResponse['success'] && isset($uomResponse['data'])) {
        // Extract UOM names from response
        if (is_array($uomResponse['data'])) {
            $uomList = array_column($uomResponse['data'], 'uomName');
        }
    }
} catch (Exception $e) {
    error_log("Failed to fetch UOM list: " . $e->getMessage());
}

// Fallback UOM list if API fails
if (empty($uomList)) {
    $uomList = [
        'KG',
        'Pieces',
        'Liters',
        'Meters',
        'KWH',
        'Cubic Meters',
        'Tons',
        'Packs',
        'Sets',
        'Units'
    ];
}

// Retrieve validation errors from session
if (isset($_SESSION['validation_errors'])) {
    $errors = $_SESSION['validation_errors'];
    unset($_SESSION['validation_errors']);
}

// Render the form
include __DIR__ . '/views/form.php';
