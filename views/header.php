<?php
if (!isset($pageTitle)) {
    $pageTitle = 'FBR Digital Invoicing';
}
if (!isset($activePage)) {
    $activePage = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- MDBootstrap -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo isset($cssPath) ? $cssPath : 'assets/custom.css'; ?>">
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-file-invoice me-2"></i><span class="d-none d-sm-inline">FBR Digital Invoicing</span><span class="d-inline d-sm-none">FBR</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $activePage === 'create' ? 'active' : ''; ?>" href="index.php">
                            <i class="fas fa-plus-circle me-1"></i><span class="d-none d-lg-inline">Create Invoice</span><span class="d-inline d-lg-none">Create</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $activePage === 'history' ? 'active' : ''; ?>" href="history.php">
                            <i class="fas fa-history me-1"></i>History
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $activePage === 'settings' ? 'active' : ''; ?>" href="api_settings.php">
                            <i class="fas fa-cog me-1"></i>Settings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
