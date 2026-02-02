<?php
session_start();
require_once __DIR__ . '/check_auth.php';

if ($_ENV['APP_DEBUG'] ?? true) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

require_once __DIR__ . '/api/config.php';
require_once __DIR__ . '/db/Database.php';

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$invoices = Database::getAllInvoices($limit, $offset);

$selectedInvoice = null;
$apiLogs = [];
if (isset($_GET['invoice_id'])) {
    $invoiceId = (int)$_GET['invoice_id'];
    $selectedInvoice = Database::getInvoiceWithItems($invoiceId);
    $apiLogs = Database::getApiLogs($invoiceId);
}

$successMessage = $_SESSION['success_message'] ?? null;
$errorMessage = $_SESSION['error_message'] ?? null;
unset($_SESSION['success_message'], $_SESSION['error_message']);

$pageTitle = 'Submission History - FBR DI';
$activePage = 'history';
require_once __DIR__ . '/views/header.php';
?>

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

        <div class="card shadow-3-strong mb-4">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0"><i class="fas fa-clipboard-list me-2"></i><span class="d-none d-sm-inline">Recent Submissions</span><span class="d-inline d-sm-none">Invoices</span></h5>
            </div>
            <div class="card-body p-0">
            
            <?php if (empty($invoices)): ?>
                <div class="alert alert-info m-3" role="alert">
                    <p class="mb-0">No invoices found. <a href="index.php" class="alert-link">Create your first invoice</a>.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="d-none d-md-table-cell">ID</th>
                            <th>Date</th>
                            <th class="d-none d-lg-table-cell">Seller</th>
                            <th class="d-none d-lg-table-cell">Buyer</th>
                            <th class="d-none d-xl-table-cell">FBR Invoice No</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($invoices as $invoice): ?>
                        <tr>
                            <td class="d-none d-md-table-cell"><?php echo htmlspecialchars($invoice['id']); ?></td>
                            <td><small><?php echo htmlspecialchars($invoice['invoice_date']); ?></small></td>
                            <td class="d-none d-lg-table-cell">
                                <strong class="d-block"><?php echo htmlspecialchars($invoice['seller_name']); ?></strong>
                                <small class="text-muted"><?php echo htmlspecialchars($invoice['seller_ntn']); ?></small>
                            </td>
                            <td class="d-none d-lg-table-cell">
                                <strong class="d-block"><?php echo htmlspecialchars($invoice['buyer_name']); ?></strong>
                                <small class="text-muted"><?php echo htmlspecialchars($invoice['buyer_ntn'] ?: 'Unregistered'); ?></small>
                            </td>
                            <td class="d-none d-xl-table-cell"><?php echo htmlspecialchars($invoice['fbr_invoice_no'] ?? 'N/A'); ?></td>
                            <td>
                                <?php
                                $statusClass = '';
                                $statusLabel = '';
                                switch ($invoice['status']) {
                                    case 'success':
                                        $statusClass = 'badge-success';
                                        $statusLabel = '<i class="fas fa-check me-1"></i>Submitted';
                                        break;
                                    case 'validation_error':
                                        $statusClass = 'badge-warning';
                                        $statusLabel = '<i class="fas fa-exclamation-triangle me-1"></i>Validation Error';
                                        break;
                                    case 'http_error':
                                        $statusClass = 'badge-danger';
                                        $statusLabel = '<i class="fas fa-times me-1"></i>HTTP Error';
                                        break;
                                    case 'draft':
                                        $statusClass = 'badge-secondary';
                                        $statusLabel = '<i class="fas fa-file me-1"></i>Draft';
                                        break;
                                    default:
                                        $statusClass = 'badge-info';
                                        $statusLabel = '<i class="fas fa-clock me-1"></i>Pending';
                                }
                                ?>
                                <span class="badge bg-<?php echo str_replace('badge-', '', $statusClass); ?>"><?php echo $statusLabel; ?></span>
                            </td>
                            <td>
                                <a href="?invoice_id=<?php echo $invoice['id']; ?>" class="btn btn-sm btn-link text-decoration-none">
                                    <i class="fas fa-eye me-1"></i><span class="d-none d-md-inline">View</span>
                                </a>
                                <?php if (in_array($invoice['status'], ['draft', 'http_error', 'validation_error'])): ?>
                                    <a href="push_to_fbr.php?invoice_id=<?php echo $invoice['id']; ?>" 
                                       class="btn btn-sm btn-primary" 
                                       onclick="return confirm('<?php echo $invoice['status'] === 'draft' ? 'Push' : 'Retry'; ?> this invoice to FBR?')">
                                        <i class="fas fa-<?php echo $invoice['status'] === 'draft' ? 'rocket' : 'redo'; ?> me-1"></i>
                                        <span class="d-none d-sm-inline"><?php echo $invoice['status'] === 'draft' ? 'Push to FBR' : 'Retry'; ?></span>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
            <?php endif; ?>
        
        <!-- Pagination -->
        <?php if (!empty($invoices)): ?>
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 mb-4">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-chevron-left me-2"></i>Previous
                        </a>
                    <?php else: ?>
                        <span></span>
                    <?php endif; ?>
                    
                    <span class="text-muted">Page <?php echo $page; ?></span>
                    
                    <?php if (count($invoices) === $limit): ?>
                        <a href="?page=<?php echo $page + 1; ?>" class="btn btn-outline-secondary">
                            Next<i class="fas fa-chevron-right ms-2"></i>
                        </a>
                    <?php else: ?>
                        <span></span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        <?php if ($selectedInvoice): ?>
        <div class="card shadow-3-strong mb-4">
            <div class="card-header bg-primary text-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                <h4 class="mb-0"><i class="fas fa-file-invoice me-2"></i><span class="d-none d-sm-inline">Invoice Details - #<?php echo htmlspecialchars($selectedInvoice['id']); ?></span><span class="d-inline d-sm-none">#<?php echo htmlspecialchars($selectedInvoice['id']); ?></span></h4>
                <?php if (in_array($selectedInvoice['status'], ['draft', 'http_error', 'validation_error'])): ?>
                    <a href="push_to_fbr.php?invoice_id=<?php echo $selectedInvoice['id']; ?>" 
                       class="btn btn-light btn-sm" 
                       onclick="return confirm('<?php echo $selectedInvoice['status'] === 'draft' ? 'Push' : 'Retry'; ?> this invoice to FBR?')">
                        <i class="fas fa-<?php echo $selectedInvoice['status'] === 'draft' ? 'rocket' : 'redo'; ?> me-1"></i><span class="d-none d-sm-inline"><?php echo $selectedInvoice['status'] === 'draft' ? 'Push to FBR' : 'Retry Submission'; ?></span>
                    </a>
                <?php endif; ?>
            </div>
            <div class="card-body p-3 p-md-4">
            
            <div class="invoice-details">
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-4 mb-4">
                        <div class="detail-group">
                            <h5 class="text-primary mb-3"><i class="fas fa-file-alt me-2"></i>Invoice Information</h5>
                            <p><strong>Type:</strong> <?php echo htmlspecialchars($selectedInvoice['invoice_type']); ?></p>
                            <p><strong>Date:</strong> <?php echo htmlspecialchars($selectedInvoice['invoice_date']); ?></p>
                            <p><strong>Scenario:</strong> <?php echo htmlspecialchars($selectedInvoice['scenario_id']); ?></p>
                            <p><strong>FBR Invoice No:</strong> <?php echo htmlspecialchars($selectedInvoice['fbr_invoice_no'] ?? 'N/A'); ?></p>
                            <p class="mb-0"><strong>Status:</strong> <?php echo htmlspecialchars($selectedInvoice['status']); ?></p>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4 mb-4">
                        <div class="detail-group">
                            <h5 class="text-primary mb-3"><i class="fas fa-store me-2"></i>Seller Information</h5>
                            <p><strong>Name:</strong> <?php echo htmlspecialchars($selectedInvoice['seller_name']); ?></p>
                            <p><strong>NTN:</strong> <?php echo htmlspecialchars($selectedInvoice['seller_ntn']); ?></p>
                            <p><strong>Province:</strong> <?php echo htmlspecialchars($selectedInvoice['seller_province']); ?></p>
                            <p class="mb-0"><strong>Address:</strong> <?php echo htmlspecialchars($selectedInvoice['seller_address']); ?></p>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4 mb-4">
                        <div class="detail-group">
                            <h5 class="text-primary mb-3"><i class="fas fa-user me-2"></i>Buyer Information</h5>
                            <p><strong>Name:</strong> <?php echo htmlspecialchars($selectedInvoice['buyer_name']); ?></p>
                            <p><strong>NTN:</strong> <?php echo htmlspecialchars($selectedInvoice['buyer_ntn'] ?: 'N/A'); ?></p>
                            <p><strong>Registration:</strong> <?php echo htmlspecialchars($selectedInvoice['buyer_reg_type']); ?></p>
                            <p><strong>Province:</strong> <?php echo htmlspecialchars($selectedInvoice['buyer_province']); ?></p>
                            <p class="mb-0"><strong>Address:</strong> <?php echo htmlspecialchars($selectedInvoice['buyer_address']); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <h5 class="text-primary mt-4 mb-3"><i class="fas fa-box me-2"></i>Invoice Items</h5>
            <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="d-none d-sm-table-cell">#</th>
                        <th class="d-none d-lg-table-cell">HS Code</th>
                        <th>Description</th>
                        <th class="d-none d-md-table-cell">Qty</th>
                        <th class="d-none d-md-table-cell">UOM</th>
                        <th class="d-none d-lg-table-cell">Rate</th>
                        <th class="d-none d-lg-table-cell">Value Excl ST</th>
                        <th class="d-none d-lg-table-cell">Sales Tax</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($selectedInvoice['items'] as $index => $item): ?>
                    <tr>
                        <td class="d-none d-sm-table-cell"><?php echo $index + 1; ?></td>
                        <td class="d-none d-lg-table-cell"><small><?php echo htmlspecialchars($item['hs_code']); ?></small></td>
                        <td><?php echo htmlspecialchars($item['product_description']); ?></td>
                        <td class="d-none d-md-table-cell"><?php echo number_format((float)$item['quantity'], 2); ?></td>
                        <td class="d-none d-md-table-cell"><small><?php echo htmlspecialchars($item['uom']); ?></small></td>
                        <td class="d-none d-lg-table-cell"><?php echo is_numeric($item['rate']) ? 'Rs. ' . number_format((float)$item['rate'], 2) : htmlspecialchars($item['rate']); ?></td>
                        <td class="d-none d-lg-table-cell">Rs. <?php echo number_format((float)$item['value_excl_st'], 2); ?></td>
                        <td class="d-none d-lg-table-cell">Rs. <?php echo number_format((float)$item['sales_tax'], 2); ?></td>
                        <td><strong>Rs. <?php echo number_format((float)$item['total_values'], 2); ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="8" class="text-end"><span class="d-none d-sm-inline">Grand </span>Total</th>
                        <th><strong>Rs. <?php echo number_format(array_sum(array_column($selectedInvoice['items'], 'total_values')), 2); ?></strong></th>
                    </tr>
                </tfoot>
            </table>
            </div>
            </div>
            </div>
        </div>

        <?php if (!empty($apiLogs)): ?>
        <div class="card shadow-3-strong mb-4">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0"><i class="fas fa-search me-2"></i><span class="d-none d-sm-inline">API Call </span>Logs</h5>
            </div>
            <div class="card-body p-3 p-md-4">
            
            <?php foreach ($apiLogs as $log): ?>
            <details class="mb-3 border rounded">
                <summary class="p-2 p-md-3 bg-light cursor-pointer">
                    <span class="badge bg-secondary me-1 mb-1"><?php echo htmlspecialchars($log['logged_at']); ?></span>
                    <span class="badge bg-info me-1 mb-1"><?php echo htmlspecialchars($log['http_method']); ?></span>
                    <span class="badge bg-<?php echo $log['http_status'] < 300 ? 'success' : 'danger'; ?> me-1 mb-1"><?php echo htmlspecialchars($log['http_status']); ?></span>
                    <span class="badge bg-dark mb-1"><?php echo htmlspecialchars($log['duration_ms']); ?>ms</span>
                </summary>
                
                <div class="p-2 p-md-3">
                    <p class="mb-2"><strong><i class="fas fa-link me-2"></i>Endpoint:</strong> <code class="d-inline-block text-break"><?php echo htmlspecialchars($log['endpoint']); ?></code></p>
                    
                    <?php if ($log['request_body']): ?>
                    <div class="mb-3">
                        <h6><i class="fas fa-arrow-up me-2"></i>Request Body:</h6>
                        <pre class="bg-light p-3 rounded"><code><?php echo htmlspecialchars($log['request_body']); ?></code></pre>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($log['response_body']): ?>
                    <div class="mb-3">
                        <h6><i class="fas fa-arrow-down me-2"></i>Response Body:</h6>
                        <pre class="bg-light p-3 rounded"><code><?php echo htmlspecialchars($log['response_body']); ?></code></pre>
                    </div>
                    <?php endif; ?>
                </div>
            </details>
            <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        <?php endif; ?>

    </div>
    
<?php require_once __DIR__ . '/views/footer.php'; ?>
