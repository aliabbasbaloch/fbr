<?php
session_start();
require_once __DIR__ . '/check_auth.php';

if ($_ENV['APP_DEBUG'] ?? true) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

require_once __DIR__ . '/api/config.php';

$envFile = __DIR__ . '/.env';
$currentConfig = [];

if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            $currentConfig[trim($key)] = trim($value);
        }
    }
}

$successMessage = $_SESSION['settings_success'] ?? null;
$errorMessage = $_SESSION['settings_error'] ?? null;
unset($_SESSION['settings_success'], $_SESSION['settings_error']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bearerToken = $_POST['bearer_token'] ?? '';
    $apiBaseUrl = $_POST['api_base_url'] ?? '';
    $appDebug = isset($_POST['app_debug']) ? 'true' : 'false';
    
    $envContent = "# FBR API Configuration\n";
    $envContent .= "FBR_BEARER_TOKEN={$bearerToken}\n";
    $envContent .= "FBR_API_BASE_URL={$apiBaseUrl}\n";
    $envContent .= "APP_DEBUG={$appDebug}\n";
    
    if (file_put_contents($envFile, $envContent)) {
        $_SESSION['settings_success'] = 'API settings updated successfully!';
    } else {
        $_SESSION['settings_error'] = 'Failed to update settings. Check file permissions.';
    }
    
    header('Location: api_settings.php');
    exit;
}

$pageTitle = 'API Settings - FBR Digital Invoicing';
$activePage = 'settings';
require_once __DIR__ . '/views/header.php';
?>


    </nav>

    <div class="container-fluid px-3 px-md-4 my-4 my-md-5">

        <?php if ($successMessage): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($successMessage); ?>
            <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if ($errorMessage): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($errorMessage); ?>
            <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <div class="card shadow-3-strong">
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-0"><i class="fas fa-cog me-2"></i><span class="d-none d-sm-inline">API Configuration</span><span class="d-inline d-sm-none">Settings</span></h4>
            </div>
            <div class="card-body p-3 p-md-4">
                <form method="POST" id="apiSettingsForm">
                    
                    <!-- Bearer Token -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-key text-primary me-2"></i>Bearer Token <span class="text-danger">*</span>
                        </label>
                        <textarea name="bearer_token" class="form-control form-control-lg" rows="5" required placeholder="Enter your FBR Bearer Token..." style="font-family: monospace;"><?php echo htmlspecialchars($currentConfig['FBR_BEARER_TOKEN'] ?? ''); ?></textarea>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle me-1"></i>Your FBR API Bearer token for authentication
                        </small>
                    </div>

                    <hr class="my-4">

                    <!-- API URL -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-globe text-success me-2"></i>API Base URL <span class="text-danger">*</span>
                        </label>
                        <input type="url" name="api_base_url" class="form-control form-control-lg" value="<?php echo htmlspecialchars($currentConfig['FBR_API_BASE_URL'] ?? 'https://esp.fbr.gov.pk:8244/FBR/v1'); ?>" required placeholder="https://" style="font-family: monospace;">
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Sandbox: https://esp.fbr.gov.pk:8244/FBR/v1 | Production: https://esp.fbr.gov.pk/FBR/v1
                        </small>
                    </div>

                    <hr class="my-4">

                    <!-- Debug Mode -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-bug text-warning me-2"></i>Development Settings
                        </label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="app_debug" id="app_debug" <?php echo ($currentConfig['APP_DEBUG'] ?? 'true') === 'true' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="app_debug">Enable Debug Mode</label>
                        </div>
                        <small class="form-text text-muted">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            Shows detailed errors. Disable in production.
                        </small>
                    </div>

                    <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="index.php" class="btn btn-light order-2 order-sm-1">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary order-1 order-sm-2">
                            <i class="fas fa-save me-2"></i><span class="d-none d-sm-inline">Save </span>Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
<?php require_once __DIR__ . '/views/footer.php'; ?>
