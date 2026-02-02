<?php

class Validator
{
    private array $errors = [];
    
    public function validateInvoice(array $data): bool
    {
        $this->errors = [];
        
        // Validate invoice header
        $this->validateInvoiceType($data['invoiceType'] ?? '');
        $this->validateInvoiceDate($data['invoiceDate'] ?? '');
        $this->validateScenarioId($data['scenarioId'] ?? '');
        
        // Validate seller information
        $this->validateNTNCNIC($data['sellerNTNCNIC'] ?? '', 'Seller');
        $this->validateBusinessName($data['sellerBusinessName'] ?? '', 'Seller');
        $this->validateProvince($data['sellerProvince'] ?? '', 'Seller');
        $this->validateAddress($data['sellerAddress'] ?? '', 'Seller');
        
        // Validate buyer information
        $this->validateBusinessName($data['buyerBusinessName'] ?? '', 'Buyer');
        $this->validateProvince($data['buyerProvince'] ?? '', 'Buyer');
        $this->validateAddress($data['buyerAddress'] ?? '', 'Buyer');
        $this->validateRegistrationType($data['buyerRegistrationType'] ?? '');
        
        // Validate buyer NTN/CNIC if registered
        if (($data['buyerRegistrationType'] ?? '') === 'Registered') {
            $this->validateNTNCNIC($data['buyerNTNCNIC'] ?? '', 'Buyer');
        }
        
        // Validate self-invoicing check
        $sellerNtn = $data['sellerNTNCNIC'] ?? '';
        $buyerNtn = $data['buyerNTNCNIC'] ?? '';
        if (!empty($sellerNtn) && !empty($buyerNtn) && $sellerNtn === $buyerNtn) {
            $this->addError('general', 'Self-invoicing not allowed: Buyer and Seller NTN/CNIC cannot be identical');
        }
        
        // Validate invoice reference number for Debit Notes
        if (($data['invoiceType'] ?? '') === 'Debit Note') {
            $this->validateInvoiceRefNo($data['invoiceRefNo'] ?? '');
        }
        
        // Validate invoice items
        if (empty($data['items']) || !is_array($data['items'])) {
            $this->addError('items', 'At least one invoice item is required');
        } else {
            foreach ($data['items'] as $index => $item) {
                $this->validateInvoiceItem($item, $index);
            }
        }
        
        return empty($this->errors);
    }
    
    private function validateInvoiceItem(array $item, int $index): void
    {
        $itemNo = $index + 1;
        
        // Required fields
        $this->validateHSCode($item['hsCode'] ?? '', $itemNo);
        $this->validateProductDescription($item['productDescription'] ?? '', $itemNo);
        $this->validateRate($item['rate'] ?? '', $itemNo);
        $this->validateUOM($item['uoM'] ?? '', $itemNo);
        $this->validateQuantity($item['quantity'] ?? '', $itemNo);
        $this->validateSaleType($item['saleType'] ?? '', $itemNo);
        
        // Monetary values
        $this->validateMonetaryValue($item['valueSalesExcludingST'] ?? '', 'Value Sales Excluding ST', $itemNo);
        $this->validateMonetaryValue($item['totalValues'] ?? '', 'Total Values', $itemNo);
        $this->validateMonetaryValue($item['salesTaxApplicable'] ?? '', 'Sales Tax Applicable', $itemNo);
        
        // Optional monetary values
        $this->validateOptionalMonetary($item['fixedNotifiedValueOrRetailPrice'] ?? '', 'Fixed Notified Value', $itemNo);
        $this->validateOptionalMonetary($item['salesTaxWithheldAtSource'] ?? '', 'Sales Tax Withheld', $itemNo);
        $this->validateOptionalMonetary($item['extraTax'] ?? '', 'Extra Tax', $itemNo);
        $this->validateOptionalMonetary($item['furtherTax'] ?? '', 'Further Tax', $itemNo);
        $this->validateOptionalMonetary($item['fedPayable'] ?? '', 'FED Payable', $itemNo);
        $this->validateOptionalMonetary($item['discount'] ?? '', 'Discount', $itemNo);
        
        // Validate sales tax calculation
        $this->validateSalesTaxCalculation(
            $item['rate'] ?? '',
            $item['valueSalesExcludingST'] ?? '',
            $item['salesTaxApplicable'] ?? '',
            $itemNo
        );
    }
    
    private function validateInvoiceType(string $value): void
    {
        if (empty($value)) {
            $this->addError('invoiceType', 'Invoice type is required');
        } elseif (!in_array($value, ['Sale Invoice', 'Debit Note'])) {
            $this->addError('invoiceType', 'Invoice type must be "Sale Invoice" or "Debit Note"');
        }
    }
    
    private function validateInvoiceDate(string $value): void
    {
        if (empty($value)) {
            $this->addError('invoiceDate', 'Invoice date is required');
            return;
        }
        
        // Check format YYYY-MM-DD
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            $this->addError('invoiceDate', 'Invoice date must be in YYYY-MM-DD format');
            return;
        }
        
        // Validate actual date
        $parts = explode('-', $value);
        if (!checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
            $this->addError('invoiceDate', 'Invoice date is not a valid date');
            return;
        }
        
        // Check not in future
        if (strtotime($value) > time()) {
            $this->addError('invoiceDate', 'Invoice date cannot be in the future');
        }
    }
    
    private function validateScenarioId(string $value): void
    {
        if (FBR_ENVIRONMENT === 'sandbox' && empty($value)) {
            $this->addError('scenarioId', 'Scenario ID is required for Sandbox environment');
        }
    }
    
    private function validateNTNCNIC(string $value, string $entity): void
    {
        if (empty($value)) {
            $this->addError(strtolower($entity) . 'NTNCNIC', "{$entity} NTN/CNIC is required");
            return;
        }
        
        // Remove any spaces or dashes
        $cleaned = preg_replace('/[\s\-]/', '', $value);
        
        // Must be 7-digit NTN, 9-digit NTN, or 13-digit CNIC
        $length = strlen($cleaned);
        if (!in_array($length, [7, 9, 13])) {
            $this->addError(
                strtolower($entity) . 'NTNCNIC',
                "{$entity} NTN must be 7 or 9 digits, or CNIC must be 13 digits"
            );
            return;
        }
        
        // Must be all digits
        if (!ctype_digit($cleaned)) {
            $this->addError(strtolower($entity) . 'NTNCNIC', "{$entity} NTN/CNIC must contain only digits");
        }
    }
    
    private function validateBusinessName(string $value, string $entity): void
    {
        if (empty($value)) {
            $this->addError(strtolower($entity) . 'BusinessName', "{$entity} business name is required");
        } elseif (strlen($value) < 3) {
            $this->addError(strtolower($entity) . 'BusinessName', "{$entity} business name must be at least 3 characters");
        }
    }
    
    private function validateProvince(string $value, string $entity): void
    {
        if (empty($value)) {
            $this->addError(strtolower($entity) . 'Province', "{$entity} province is required");
        }
    }
    
    private function validateAddress(string $value, string $entity): void
    {
        if (empty($value)) {
            $this->addError(strtolower($entity) . 'Address', "{$entity} address is required");
        } elseif (strlen($value) < 10) {
            $this->addError(strtolower($entity) . 'Address', "{$entity} address must be at least 10 characters");
        }
    }
    
    private function validateRegistrationType(string $value): void
    {
        if (empty($value)) {
            $this->addError('buyerRegistrationType', 'Buyer registration type is required');
        } elseif (!in_array($value, ['Registered', 'Unregistered'])) {
            $this->addError('buyerRegistrationType', 'Registration type must be "Registered" or "Unregistered"');
        }
    }
    
    private function validateInvoiceRefNo(string $value): void
    {
        if (empty($value)) {
            $this->addError('invoiceRefNo', 'Invoice reference number is required for Debit Notes');
        }
    }
    
    private function validateHSCode(string $value, int $itemNo): void
    {
        if (empty($value)) {
            $this->addError("item_{$itemNo}_hsCode", "Item {$itemNo}: HS Code is required");
        }
    }
    
    private function validateProductDescription(string $value, int $itemNo): void
    {
        if (empty($value)) {
            $this->addError("item_{$itemNo}_productDescription", "Item {$itemNo}: Product description is required");
        } elseif (strlen($value) < 3) {
            $this->addError("item_{$itemNo}_productDescription", "Item {$itemNo}: Product description must be at least 3 characters");
        }
    }
    
    private function validateRate(string $value, int $itemNo): void
    {
        if (empty($value)) {
            $this->addError("item_{$itemNo}_rate", "Item {$itemNo}: Rate is required");
        } elseif (!preg_match('/^\d+(\.\d+)?%?$/', $value)) {
            $this->addError("item_{$itemNo}_rate", "Item {$itemNo}: Rate must be a valid percentage (e.g., 18%)");
        }
    }
    
    private function validateUOM(string $value, int $itemNo): void
    {
        if (empty($value)) {
            $this->addError("item_{$itemNo}_uoM", "Item {$itemNo}: Unit of Measure is required");
        }
    }
    
    private function validateQuantity(string $value, int $itemNo): void
    {
        if ($value === '' || $value === null) {
            $this->addError("item_{$itemNo}_quantity", "Item {$itemNo}: Quantity is required");
            return;
        }
        
        if (!is_numeric($value)) {
            $this->addError("item_{$itemNo}_quantity", "Item {$itemNo}: Quantity must be a number");
            return;
        }
        
        if ((float)$value < 0) {
            $this->addError("item_{$itemNo}_quantity", "Item {$itemNo}: Quantity cannot be negative");
        }
    }
    
    private function validateSaleType(string $value, int $itemNo): void
    {
        if (empty($value)) {
            $this->addError("item_{$itemNo}_saleType", "Item {$itemNo}: Sale type is required");
        }
    }
    
    private function validateMonetaryValue(string $value, string $fieldName, int $itemNo): void
    {
        if ($value === '' || $value === null) {
            $this->addError("item_{$itemNo}_" . $this->fieldToKey($fieldName), "Item {$itemNo}: {$fieldName} is required");
            return;
        }
        
        if (!is_numeric($value)) {
            $this->addError("item_{$itemNo}_" . $this->fieldToKey($fieldName), "Item {$itemNo}: {$fieldName} must be a number");
            return;
        }
        
        if ((float)$value < 0) {
            $this->addError("item_{$itemNo}_" . $this->fieldToKey($fieldName), "Item {$itemNo}: {$fieldName} cannot be negative");
        }
    }
    
    private function validateOptionalMonetary(string $value, string $fieldName, int $itemNo): void
    {
        if ($value === '' || $value === null) {
            return; // Optional field
        }
        
        if (!is_numeric($value)) {
            $this->addError("item_{$itemNo}_" . $this->fieldToKey($fieldName), "Item {$itemNo}: {$fieldName} must be a number");
            return;
        }
        
        if ((float)$value < 0) {
            $this->addError("item_{$itemNo}_" . $this->fieldToKey($fieldName), "Item {$itemNo}: {$fieldName} cannot be negative");
        }
    }
    
    private function validateSalesTaxCalculation(
        string $rate,
        string $valueSalesExcl,
        string $salesTax,
        int $itemNo
    ): void {
        if (empty($rate) || empty($valueSalesExcl) || empty($salesTax)) {
            return; // Already validated as required
        }
        
        // Extract rate percentage
        $rateValue = (float) str_replace('%', '', $rate);
        $valueExcl = (float) $valueSalesExcl;
        $taxApplicable = (float) $salesTax;
        
        // Calculate expected tax
        $expectedTax = round(($valueExcl * $rateValue) / 100, 2);
        
        // Allow small rounding difference (0.01)
        if (abs($expectedTax - $taxApplicable) > 0.01) {
            $this->addError(
                "item_{$itemNo}_salesTaxApplicable",
                "Item {$itemNo}: Sales tax calculation mismatch. Expected {$expectedTax}, got {$taxApplicable}"
            );
        }
    }
    
    private function fieldToKey(string $fieldName): string
    {
        return lcfirst(str_replace(' ', '', $fieldName));
    }
    
    private function addError(string $field, string $message): void
    {
        $this->errors[$field] = $message;
    }
    
    public function getErrors(): array
    {
        return $this->errors;
    }
    
    public function getError(string $field): ?string
    {
        return $this->errors[$field] ?? null;
    }
    
    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }
}
