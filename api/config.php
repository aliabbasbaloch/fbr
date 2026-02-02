<?php
/**
 * config.php
 * FBR API Configuration
 * 
 * Contains all API endpoints, environment settings, and security tokens.
 * Bearer token should be stored in .env file for production.
 */

// Load environment variables from .env file
function loadEnv(): void
{
    $envFile = __DIR__ . '/../.env';
    
    if (!file_exists($envFile)) {
        return;
    }
    
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        // Parse KEY=VALUE
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            // Remove quotes if present
            $value = trim($value, '"\'');
            
            // Set environment variable if not already set
            if (!getenv($key)) {
                putenv("{$key}={$value}");
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
            }
        }
    }
}

// Load environment variables
loadEnv();

// Environment: sandbox or production
define('FBR_ENVIRONMENT', getenv('FBR_ENVIRONMENT') ?: 'sandbox');

// Bearer Token (DO NOT commit actual token to version control)
define('FBR_BEARER_TOKEN', getenv('FBR_BEARER_TOKEN') ?: 'YOUR_SANDBOX_TOKEN_HERE');

// FBR API Base URLs
define('FBR_BASE_URL_SANDBOX', 'https://gw.fbr.gov.pk');
define('FBR_BASE_URL_PRODUCTION', 'https://gw.fbr.gov.pk');

// Select base URL based on environment
define('FBR_BASE_URL', FBR_ENVIRONMENT === 'production' ? FBR_BASE_URL_PRODUCTION : FBR_BASE_URL_SANDBOX);

// API Endpoints
$FBR_ENDPOINTS = [
    // Digital Invoicing Endpoints
    'post_invoice' => FBR_BASE_URL . '/di_data/v1/di/postinvoicedata_sb',
    'validate_invoice' => FBR_BASE_URL . '/di_data/v1/di/validateinvoicedata_sb',
    
    // Reference Data Endpoints
    'provinces' => FBR_BASE_URL . '/pdi/v1/provinces',
    'hs_codes' => FBR_BASE_URL . '/pdi/v1/itemdesccode',
    'uom_list' => FBR_BASE_URL . '/pdi/v1/uom',
    'sale_types' => FBR_BASE_URL . '/pdi/v2/SaleTypeToRate',
    'registration_type' => FBR_BASE_URL . '/dist/v1/Get_Reg_Type',
];

// Production endpoints (when environment is set to production)
if (FBR_ENVIRONMENT === 'production') {
    $FBR_ENDPOINTS['post_invoice'] = FBR_BASE_URL . '/di_data/v1/di/postinvoicedata';
    $FBR_ENDPOINTS['validate_invoice'] = FBR_BASE_URL . '/di_data/v1/di/validateinvoicedata';
}

// API Configuration
define('FBR_API_TIMEOUT', 30); // seconds
define('FBR_API_RETRY_ATTEMPTS', 3);
define('FBR_API_RETRY_DELAY', 1000); // milliseconds

// FBR Sandbox Scenario IDs
$FBR_SCENARIOS = [
    'SN001' => 'Goods at standard rate to registered buyers',
    'SN002' => 'Goods at standard rate to unregistered buyers',
    'SN005' => 'Reduced rate sale',
    'SN006' => 'Exempt goods sale',
    'SN007' => 'Zero rated sale',
    'SN008' => 'Sale of 3rd schedule goods',
    'SN010' => 'Telecom services rendered or provided',
    'SN017' => 'Sale of Goods where FED is in ST mode',
    'SN019' => 'Services rendered or provided',
    'SN026' => 'Sale to End Consumer by retailers',
];

// Sale Types
$FBR_SALE_TYPES = [
    'Goods at Standard Rate (default)',
    'Goods at Reduced Rate',
    'Goods at zero-rate',
    'Exempt Goods',
    '3rd Schedule Goods',
    'Goods (FED in ST Mode)',
    'Services',
    'Telecommunication services',
];

// Tax Rates
$FBR_TAX_RATES = [
    '0%',
    '1%',
    '2%',
    '5%',
    '10%',
    '12%',
    '15%',
    '17%',
    '18%',
];

// Validation Rules
define('NTN_LENGTH_7', 7);
define('NTN_LENGTH_9', 9);
define('CNIC_LENGTH', 13);
define('DECIMAL_PLACES', 4);
define('MONEY_DECIMAL_PLACES', 2);

// Error Messages
$FBR_ERROR_MESSAGES = [
    '0001' => 'Seller not registered for sales tax',
    '0002' => 'Invalid Buyer Registration No or NTN',
    '0003' => 'Provide proper invoice type',
    '0005' => 'Provide date in valid format',
    '0019' => 'Please provide HS Code',
    '0020' => 'Please provide Rate',
    '0046' => 'Provide rate',
    '0052' => 'Please provide valid HS Code',
    '0058' => 'Self-invoicing not allowed',
    '0104' => 'Calculated percentage sales tax does not match',
];

// Helper function to get endpoint URL
function getFBREndpoint(string $name): string
{
    global $FBR_ENDPOINTS;
    return $FBR_ENDPOINTS[$name] ?? '';
}

// Helper function to get scenario description
function getScenarioDescription(string $scenarioId): string
{
    global $FBR_SCENARIOS;
    return $FBR_SCENARIOS[$scenarioId] ?? 'Unknown Scenario';
}

// Helper function to get all scenarios
function getAllScenarios(): array
{
    global $FBR_SCENARIOS;
    return $FBR_SCENARIOS;
}

// Helper function to get all sale types
function getAllSaleTypes(): array
{
    global $FBR_SALE_TYPES;
    return $FBR_SALE_TYPES;
}

// Helper function to get all tax rates
function getAllTaxRates(): array
{
    global $FBR_TAX_RATES;
    return $FBR_TAX_RATES;
}

// Helper function to get error message
function getFBRErrorMessage(string $errorCode): string
{
    global $FBR_ERROR_MESSAGES;
    return $FBR_ERROR_MESSAGES[$errorCode] ?? 'Unknown error';
}
