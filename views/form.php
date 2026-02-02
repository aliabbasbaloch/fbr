<?php
$pageTitle = 'FBR Digital Invoicing - Create Invoice';
$activePage = 'create';
require_once __DIR__ . '/header.php';
?>

    <div class="container-fluid px-3 px-md-4 my-4 my-md-5">
        <div class="card shadow-3-strong">
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-0"><i class="fas fa-file-invoice me-2"></i><span class="d-none d-sm-inline">Create New Invoice</span><span class="d-inline d-sm-none">New Invoice</span></h4>
            </div>
            <div class="card-body p-3 p-md-4">

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Validation Errors</h5>
            <ul class="mb-0">
                <?php foreach ($errors as $field => $message): ?>
                    <li><strong><?php echo htmlspecialchars($field); ?>:</strong> <?php echo htmlspecialchars($message); ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <form method="POST" action="submit.php" id="invoiceForm">
            
            <h5 class="border-bottom pb-3 mb-4 text-primary"><i class="fas fa-info-circle me-2"></i>Invoice Information</h5>
                
                <div class="row mb-4">
                    <div class="col-12 col-md-4 mb-3 mb-md-0">
                        <label class="form-label fw-bold">Invoice Type <span class="text-danger">*</span></label>
                        <select name="invoiceType" id="invoiceType" class="form-select form-select-lg" required>
                            <option value="">-- Select Type --</option>
                            <option value="Sale Invoice" <?php echo ($formData['invoiceType'] ?? '') === 'Sale Invoice' ? 'selected' : ''; ?>>Sale Invoice</option>
                            <option value="Debit Note" <?php echo ($formData['invoiceType'] ?? '') === 'Debit Note' ? 'selected' : ''; ?>>Debit Note</option>
                        </select>
                    </div>
                    
                    <div class="col-12 col-md-4 mb-3 mb-md-0">
                        <label class="form-label fw-bold">Invoice Date <span class="text-danger">*</span></label>
                        <input type="date" name="invoiceDate" id="invoiceDate" class="form-control form-control-lg" 
                               value="<?php echo htmlspecialchars($formData['invoiceDate'] ?? date('Y-m-d')); ?>" 
                               max="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <?php if (FBR_ENVIRONMENT === 'sandbox'): ?>
                    <div class="col-12 col-md-4 mb-3 mb-md-0">
                        <label class="form-label fw-bold">Sandbox Scenario <span class="text-danger">*</span></label>
                        <select name="scenarioId" id="scenarioId" class="form-select form-select-lg" required>
                            <option value="">-- Select Scenario --</option>
                            <?php foreach (getAllScenarios() as $id => $description): ?>
                                <option value="<?php echo $id; ?>" <?php echo ($formData['scenarioId'] ?? '') === $id ? 'selected' : ''; ?>>
                                    <?php echo $id; ?> - <?php echo htmlspecialchars($description); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="row mb-4" id="invoiceRefNoRow" style="display: none;">
                    <div class="col-12">
                        <label class="form-label fw-bold">Invoice Reference Number <span class="text-danger">*</span></label>
                        <input type="text" name="invoiceRefNo" id="invoiceRefNo" class="form-control form-control-lg" 
                               value="<?php echo htmlspecialchars($formData['invoiceRefNo'] ?? ''); ?>" 
                               placeholder="Original invoice number for debit note">
                    </div>
                </div>

            <h5 class="border-bottom pb-3 mb-4 mt-5 text-primary"><i class="fas fa-building me-2"></i>Seller Information</h5>
                
                <div class="row mb-4">
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <label class="form-label fw-bold">NTN/CNIC <span class="text-danger">*</span></label>
                        <input type="text" name="sellerNTNCNIC" id="sellerNTNCNIC" class="form-control form-control-lg"
                               value="<?php echo htmlspecialchars($formData['sellerNTNCNIC'] ?? ''); ?>" 
                               placeholder="7-digit NTN, 9-digit NTN, or 13-digit CNIC" required style="font-family: monospace;">
                    </div>
                    
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold">Business Name <span class="text-danger">*</span></label>
                        <input type="text" name="sellerBusinessName" id="sellerBusinessName" class="form-control form-control-lg" 
                               value="<?php echo htmlspecialchars($formData['sellerBusinessName'] ?? ''); ?>" 
                               placeholder="Registered business name" required>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <label class="form-label fw-bold">Province <span class="text-danger">*</span></label>
                        <select name="sellerProvince" id="sellerProvince" class="form-select form-select-lg" required>
                            <option value="">-- Select Province --</option>
                            <?php foreach ($provinces as $province): ?>
                                <option value="<?php echo htmlspecialchars($province); ?>" 
                                        <?php echo ($formData['sellerProvince'] ?? '') === $province ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($province); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold">Address <span class="text-danger">*</span></label>
                        <input type="text" name="sellerAddress" id="sellerAddress" class="form-control form-control-lg" 
                               value="<?php echo htmlspecialchars($formData['sellerAddress'] ?? ''); ?>" 
                               placeholder="Complete business address" required>
                    </div>
                </div>

            <h5 class="border-bottom pb-3 mb-4 mt-5 text-primary"><i class="fas fa-user me-2"></i>Buyer Information</h5>
                
                <div class="row mb-4">
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <label class="form-label fw-bold">Registration Type <span class="text-danger">*</span></label>
                        <select name="buyerRegistrationType" id="buyerRegistrationType" class="form-select form-select-lg" required>
                            <option value="">-- Select Type --</option>
                            <option value="Registered" <?php echo ($formData['buyerRegistrationType'] ?? '') === 'Registered' ? 'selected' : ''; ?>>Registered</option>
                            <option value="Unregistered" <?php echo ($formData['buyerRegistrationType'] ?? '') === 'Unregistered' ? 'selected' : ''; ?>>Unregistered</option>
                        </select>
                    </div>
                    
                    <div class="col-12 col-md-6" id="buyerNTNGroup">
                        <label class="form-label fw-bold">NTN/CNIC <span class="text-danger">*</span></label>
                        <input type="text" name="buyerNTNCNIC" id="buyerNTNCNIC" class="form-control form-control-lg" 
                               value="<?php echo htmlspecialchars($formData['buyerNTNCNIC'] ?? ''); ?>" 
                               placeholder="Required for registered buyers" style="font-family: monospace;">
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <label class="form-label fw-bold">Business/Person Name <span class="text-danger">*</span></label>
                        <input type="text" name="buyerBusinessName" id="buyerBusinessName" class="form-control form-control-lg" 
                               value="<?php echo htmlspecialchars($formData['buyerBusinessName'] ?? ''); ?>" 
                               placeholder="Buyer name" required>
                    </div>
                    
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold">Province <span class="text-danger">*</span></label>
                        <select name="buyerProvince" id="buyerProvince" class="form-select form-select-lg" required>
                            <option value="">-- Select Province --</option>
                            <?php foreach ($provinces as $province): ?>
                                <option value="<?php echo htmlspecialchars($province); ?>" 
                                        <?php echo ($formData['buyerProvince'] ?? '') === $province ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($province); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-12">
                        <label class="form-label fw-bold">Address <span class="text-danger">*</span></label>
                        <input type="text" name="buyerAddress" id="buyerAddress" class="form-control form-control-lg" 
                               value="<?php echo htmlspecialchars($formData['buyerAddress'] ?? ''); ?>" 
                               placeholder="Complete address" required>
                    </div>
                </div>

            <h5 class="border-bottom pb-3 mb-4 mt-5 text-primary"><i class="fas fa-box me-2"></i>Invoice Items</h5>
                
                <div id="itemsContainer">
                    <?php 
                    $items = $formData['items'] ?? [[]];
                    foreach ($items as $index => $item): 
                    ?>
                    <div class="card mb-4 shadow-2" data-item-index="<?php echo $index; ?>">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <h6 class="mb-0"><i class="fas fa-box me-2"></i>Item #<span class="item-number"><?php echo $index + 1; ?></span></h6>
                            <?php if ($index > 0): ?>
                            <button type="button" class="btn btn-light btn-sm" onclick="removeItem(this)"><i class="fas fa-times me-1"></i>Remove</button>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                        
                        <div class="row mb-4">
                            <div class="col-12 col-md-6 mb-3 mb-md-0">
                                <label class="form-label fw-bold">HS Code <span class="text-danger">*</span></label>
                                <input type="text" name="items[<?php echo $index; ?>][hsCode]" class="form-control form-control-lg"
                                       value="<?php echo htmlspecialchars($item['hsCode'] ?? ''); ?>" 
                                       placeholder="e.g., 0101.2100" required style="font-family: monospace;">
                            </div>
            
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">Product Description <span class="text-danger">*</span></label>
                                <input type="text" name="items[<?php echo $index; ?>][productDescription]" class="form-control form-control-lg"
                                       value="<?php echo htmlspecialchars($item['productDescription'] ?? ''); ?>" 
                                       placeholder="Product/service description" required>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-0">
                                <label class="form-label fw-bold">Sale Type <span class="text-danger">*</span></label>
                                <select name="items[<?php echo $index; ?>][saleType]" class="form-select form-select-lg" required>
                                    <option value="">-- Select Sale Type --</option>
                                    <?php foreach (getAllSaleTypes() as $saleType): ?>
                                        <option value="<?php echo htmlspecialchars($saleType); ?>" 
                                                <?php echo ($item['saleType'] ?? '') === $saleType ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($saleType); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-0">
                                <label class="form-label fw-bold">Tax Rate <span class="text-danger">*</span></label>
                                <select name="items[<?php echo $index; ?>][rate]" class="form-select form-select-lg rate-field" required>
                                    <option value="">-- Select Rate --</option>
                                    <?php foreach (getAllTaxRates() as $rate): ?>
                                        <option value="<?php echo $rate; ?>" 
                                                <?php echo ($item['rate'] ?? '') === $rate ? 'selected' : ''; ?>>
                                            <?php echo $rate; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-0">
                                <label class="form-label fw-bold">Unit of Measure <span class="text-danger">*</span></label>
                                <select name="items[<?php echo $index; ?>][uoM]" class="form-select form-select-lg" required>
                                    <option value="">-- Select UOM --</option>
                                    <?php foreach ($uomList as $uom): ?>
                                        <option value="<?php echo htmlspecialchars($uom); ?>" 
                                                <?php echo ($item['uoM'] ?? '') === $uom ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($uom); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-12 col-sm-6 col-md-3">
                                <label class="form-label fw-bold">Quantity <span class="text-danger">*</span></label>
                                <input type="number" name="items[<?php echo $index; ?>][quantity]" class="form-control form-control-lg" 
                                       value="<?php echo htmlspecialchars($item['quantity'] ?? ''); ?>" 
                                       step="0.0001" min="0" placeholder="0.0000" required>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-12 col-md-4 mb-3 mb-md-0">
                                <label class="form-label fw-bold">Value Excl. ST <span class="text-danger">*</span></label>
                                <input type="number" name="items[<?php echo $index; ?>][valueSalesExcludingST]" class="form-control form-control-lg value-excl-st" value="<?php echo htmlspecialchars($item['valueSalesExcludingST'] ?? ''); ?>" 
                                       step="0.01" min="0" placeholder="0.00" required>
                            </div>
                            
                            <div class="col-12 col-md-4 mb-3 mb-md-0">
                                <label class="form-label fw-bold">Sales Tax Applicable <span class="text-danger">*</span></label>
                                <input type="number" name="items[<?php echo $index; ?>][salesTaxApplicable]" class="form-control form-control-lg sales-tax"
                                       value="<?php echo htmlspecialchars($item['salesTaxApplicable'] ?? ''); ?>" 
                                       step="0.01" min="0" placeholder="0.00" required>
                            </div>
                            
                            <div class="col-12 col-md-4">
                                <label class="form-label fw-bold">Total Value <span class="text-danger">*</span></label>
                                <input type="number" name="items[<?php echo $index; ?>][totalValues]" class="form-control form-control-lg total-value"
                                       value="<?php echo htmlspecialchars($item['totalValues'] ?? ''); ?>" 
                                       step="0.01" min="0" placeholder="0.00" required>
                            </div>
                        </div>
                        
                        <details class="mb-3">
                            <summary class="btn btn-outline-secondary btn-sm"><i class="fas fa-plus-circle me-2"></i>Optional Tax Fields</summary>
                            <div class="row mb-4 mt-3">
                                <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-0">
                                    <label class="form-label fw-bold">Fixed/Notified Value</label>
                                    <input type="number" name="items[<?php echo $index; ?>][fixedNotifiedValueOrRetailPrice]" class="form-control form-control-lg"
                                           value="<?php echo htmlspecialchars($item['fixedNotifiedValueOrRetailPrice'] ?? ''); ?>" 
                                           step="0.01" min="0" placeholder="0.00">
                                </div>
                                
                                <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-0">
                                    <label class="form-label fw-bold">ST Withheld at Source</label>
                                    <input type="number" name="items[<?php echo $index; ?>][salesTaxWithheldAtSource]" class="form-control form-control-lg" 
                                           value="<?php echo htmlspecialchars($item['salesTaxWithheldAtSource'] ?? ''); ?>" 
                                           step="0.01" min="0" placeholder="0.00">
                                </div>
                                
                                <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-0">
                                    <label class="form-label fw-bold">Extra Tax</label>
                                    <input type="number" name="items[<?php echo $index; ?>][extraTax]" class="form-control form-control-lg" 
                                           value="<?php echo htmlspecialchars($item['extraTax'] ?? ''); ?>" 
                                           step="0.01" min="0" placeholder="0.00">
                                </div>
                                
                                <div class="col-12 col-sm-6 col-md-3">
                                    <label class="form-label fw-bold">Further Tax</label>
                                    <input type="number" name="items[<?php echo $index; ?>][furtherTax]" class="form-control form-control-lg" 
                                           value="<?php echo htmlspecialchars($item['furtherTax'] ?? ''); ?>" 
                                           step="0.01" min="0" placeholder="0.00">
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-0">
                                    <label class="form-label fw-bold">FED Payable</label>
                                    <input type="number" name="items[<?php echo $index; ?>][fedPayable]" class="form-control form-control-lg" 
                                           value="<?php echo htmlspecialchars($item['fedPayable'] ?? ''); ?>" 
                                           step="0.01" min="0" placeholder="0.00">
                                </div>
                                
                                <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-0">
                                    <label class="form-label fw-bold">Discount</label>
                                    <input type="number" name="items[<?php echo $index; ?>][discount]" class="form-control form-control-lg" 
                                           value="<?php echo htmlspecialchars($item['discount'] ?? ''); ?>" 
                                           step="0.01" min="0" placeholder="0.00">
                                </div>
                                
                                <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-0">
                                    <label class="form-label fw-bold">SRO Schedule No</label>
                                    <input type="text" name="items[<?php echo $index; ?>][sroScheduleNo]" class="form-control form-control-lg" 
                                           value="<?php echo htmlspecialchars($item['sroScheduleNo'] ?? ''); ?>" 
                                           placeholder="Optional">
                                </div>
                                
                                <div class="col-12 col-sm-6 col-md-3">
                                    <label class="form-label fw-bold">SRO Item Serial No</label>
                                    <input type="text" name="items[<?php echo $index; ?>][sroItemSerialNo]" class="form-control form-control-lg" 
                                           value="<?php echo htmlspecialchars($item['sroItemSerialNo'] ?? ''); ?>" 
                                           placeholder="Optional">
                                </div>
                            </div>
                        </details>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <button type="button" class="btn btn-secondary mb-4" onclick="addItem()"><i class="fas fa-plus me-2"></i>Add Another Item</button>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-2 mt-4 pt-3 border-top">
                <a href="history.php" class="btn btn-outline-secondary order-2 order-md-1">
                    <i class="fas fa-history me-2"></i><span class="d-none d-sm-inline">View </span>History
                </a>
                <button type="submit" class="btn btn-primary btn-lg order-1 order-md-2">
                    <i class="fas fa-save me-2"></i>Save Invoice<span class="d-none d-sm-inline"> Locally</span>
                </button>
            </div>
        </form>
        </div>
        </div>
    </div>

<?php require_once __DIR__ . '/footer.php'; ?>
