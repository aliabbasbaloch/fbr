<?php
$pageTitle = 'Invoice Submission Result - FBR DI';
$activePage = '';
require_once __DIR__ . '/header.php';
?>

    <div class="container my-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-receipt me-2"></i>Invoice Submission Result</h4>
            </div>
            <div class="card-body">

        <?php if ($result['success']): ?>
        <!-- Success Result -->
        <div class="alert alert-success" role="alert">
            <h5 class="alert-heading"><i class="fas fa-check-circle me-2"></i>Invoice Submitted Successfully!</h5>
            <hr>
            <div class="mt-3">
                <p class="mb-2"><strong>FBR Invoice Number:</strong> <?php echo htmlspecialchars($result['invoice_number']); ?></p>
                <p class="mb-2"><strong>Date & Time:</strong> <?php echo htmlspecialchars($result['dated']); ?></p>
                <p class="mb-0"><strong>Status:</strong> <?php echo htmlspecialchars($result['validation_response']['status']); ?></p>
            </div>
        </div>

        <?php if (!empty($result['validation_response']['invoiceStatuses'])): ?>
        <div class="mt-4">
            <h5 class="mb-3"><i class="fas fa-box me-2"></i>Item-wise Status</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Item #</th>
                            <th>FBR Invoice No</th>
                            <th>Status Code</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($result['validation_response']['invoiceStatuses'] as $itemStatus): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($itemStatus['itemSNo']); ?></td>
                        <td><?php echo htmlspecialchars($itemStatus['invoiceNo']); ?></td>
                        <td><?php echo htmlspecialchars($itemStatus['statusCode']); ?></td>
                        <td>
                            <?php if ($itemStatus['statusCode'] === '00'): ?>
                                <span class="badge bg-success"><i class="fas fa-check me-1"></i><?php echo htmlspecialchars($itemStatus['status']); ?></span>
                            <?php else: ?>
                                <span class="badge bg-danger"><i class="fas fa-times me-1"></i><?php echo htmlspecialchars($itemStatus['status']); ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <!-- Error Result -->
        <div class="alert alert-danger" role="alert">
            <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Invoice Submission Failed</h5>
            <hr>
            <div class="mt-3">
                <?php if (!empty($result['error_code'])): ?>
                <p class="mb-2"><strong>Error Code:</strong> <?php echo htmlspecialchars($result['error_code']); ?></p>
                <?php endif; ?>
                
                <p class="mb-2"><strong>Error Message:</strong> <?php echo htmlspecialchars($result['error']); ?></p>
                
                <?php if (!empty($result['validation_response']['status'])): ?>
                <p class="mb-0"><strong>Status:</strong> <?php echo htmlspecialchars($result['validation_response']['status']); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($result['validation_response']['invoiceStatuses'])): ?>
        <div class="mt-4">
            <h5 class="mb-3"><i class="fas fa-box me-2"></i>Item-wise Errors</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Item #</th>
                            <th>Status Code</th>
                            <th>Status</th>
                            <th>Error Message</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($result['validation_response']['invoiceStatuses'] as $itemStatus): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($itemStatus['itemSNo']); ?></td>
                        <td><?php echo htmlspecialchars($itemStatus['statusCode']); ?></td>
                        <td>
                            <span class="badge bg-danger"><i class="fas fa-times me-1"></i><?php echo htmlspecialchars($itemStatus['status']); ?></span>
                        </td>
                        <td><?php echo htmlspecialchars($itemStatus['error'] ?? 'N/A'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Troubleshooting Tips -->
        <div class="mt-4">
            <h5 class="mb-3"><i class="fas fa-lightbulb me-2"></i>Troubleshooting Tips</h5>
            <ul class="list-group">
                <?php if (!empty($result['error_code'])): ?>
                    <li class="list-group-item"><?php echo htmlspecialchars(getFBRErrorMessage($result['error_code'])); ?></li>
                <?php endif; ?>
                
                <?php if ($result['http_code'] === 401): ?>
                    <li class="list-group-item">Check that your Bearer token is valid and not expired.</li>
                    <li class="list-group-item">Verify the token is correctly set in your .env file.</li>
                <?php elseif ($result['http_code'] >= 500): ?>
                    <li class="list-group-item">FBR server is experiencing issues. Please try again later.</li>
                    <li class="list-group-item">Consider implementing retry logic with exponential backoff.</li>
                <?php else: ?>
                    <li class="list-group-item">Verify all required fields are filled correctly.</li>
                    <li class="list-group-item">Check that HS Code matches the selected Sale Type.</li>
                    <li class="list-group-item">Ensure sales tax calculation is correct: (Value × Rate) / 100.</li>
                    <li class="list-group-item">Confirm Buyer and Seller NTN/CNIC are not identical.</li>
                <?php endif; ?>
            </ul>
        </div>
        <?php endif; ?>

        <!-- Technical Details -->
        <div class="accordion mt-4" id="technicalDetailsAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingTechnical">
                    <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseTechnical">
                        <i class="fas fa-wrench me-2"></i>Technical Details
                    </button>
                </h2>
                <div id="collapseTechnical" class="accordion-collapse collapse" data-mdb-parent="#technicalDetailsAccordion">
                    <div class="accordion-body">
                        <p><strong>HTTP Status:</strong> <?php echo htmlspecialchars($result['http_code']); ?></p>
                        <p><strong>Response Time:</strong> <?php echo htmlspecialchars($result['duration_ms'] ?? 'N/A'); ?> ms</p>
                        
                        <?php if (!empty($result['data'])): ?>
                        <div class="mt-3">
                            <h6>Full API Response:</h6>
                            <pre class="bg-light p-3 rounded"><code><?php echo htmlspecialchars(json_encode($result['data'], JSON_PRETTY_PRINT)); ?></code></pre>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex gap-2 mt-4">
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-arrow-left me-2"></i>Create New Invoice
            </a>
            <a href="history.php" class="btn btn-secondary">
                <i class="fas fa-history me-2"></i>View History
            </a>
        </div>

            </div>
        </div>
    </div>

<?php require_once __DIR__ . '/footer.php'; ?>
