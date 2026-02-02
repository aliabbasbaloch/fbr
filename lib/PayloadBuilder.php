<?php

class PayloadBuilder
{
    public function buildInvoicePayload(array $formData): array
    {
        $payload = [
            'invoiceType' => $formData['invoiceType'],
            'invoiceDate' => $formData['invoiceDate'],
            'sellerNTNCNIC' => $this->cleanNTNCNIC($formData['sellerNTNCNIC']),
            'sellerBusinessName' => trim($formData['sellerBusinessName']),
            'sellerProvince' => trim($formData['sellerProvince']),
            'sellerAddress' => trim($formData['sellerAddress']),
            'buyerBusinessName' => trim($formData['buyerBusinessName']),
            'buyerProvince' => trim($formData['buyerProvince']),
            'buyerAddress' => trim($formData['buyerAddress']),
            'buyerRegistrationType' => $formData['buyerRegistrationType'],
        ];
        
        // Add buyer NTN/CNIC if registered
        if ($formData['buyerRegistrationType'] === 'Registered' && !empty($formData['buyerNTNCNIC'])) {
            $payload['buyerNTNCNIC'] = $this->cleanNTNCNIC($formData['buyerNTNCNIC']);
        }
        
        // Add invoice reference number for Debit Notes
        if ($formData['invoiceType'] === 'Debit Note' && !empty($formData['invoiceRefNo'])) {
            $payload['invoiceRefNo'] = trim($formData['invoiceRefNo']);
        }
        
        // Add scenario ID for Sandbox
        if (FBR_ENVIRONMENT === 'sandbox' && !empty($formData['scenarioId'])) {
            $payload['scenarioId'] = $formData['scenarioId'];
        }
        
        // Build items array
        $payload['Items'] = $this->buildItemsArray($formData['items'] ?? []);
        
        return $payload;
    }
    
    private function buildItemsArray(array $items): array
    {
        $result = [];
        
        foreach ($items as $item) {
            $itemPayload = [
                'hsCode' => trim($item['hsCode']),
                'productDescription' => trim($item['productDescription']),
                'rate' => $this->formatRate($item['rate']),
                'uoM' => trim($item['uoM']),
                'quantity' => $this->formatDecimal($item['quantity'], 4),
                'totalValues' => $this->formatDecimal($item['totalValues'], 2),
                'valueSalesExcludingST' => $this->formatDecimal($item['valueSalesExcludingST'], 2),
                'fixedNotifiedValueOrRetailPrice' => $this->formatDecimal($item['fixedNotifiedValueOrRetailPrice'] ?? 0, 2),
                'salesTaxApplicable' => $this->formatDecimal($item['salesTaxApplicable'], 2),
                'salesTaxWithheldAtSource' => $this->formatDecimal($item['salesTaxWithheldAtSource'] ?? 0, 2),
                'extraTax' => $this->formatDecimal($item['extraTax'] ?? 0, 2),
                'furtherTax' => $this->formatDecimal($item['furtherTax'] ?? 0, 2),
                'saleType' => trim($item['saleType']),
            ];
            
            // Add optional fields if provided
            if (!empty($item['discount'])) {
                $itemPayload['discount'] = $this->formatDecimal($item['discount'], 2);
            }
            
            if (!empty($item['fedPayable'])) {
                $itemPayload['fedPayable'] = $this->formatDecimal($item['fedPayable'], 2);
            }
            
            if (!empty($item['sroScheduleNo'])) {
                $itemPayload['sroScheduleNo'] = trim($item['sroScheduleNo']);
            }
            
            if (!empty($item['sroItemSerialNo'])) {
                $itemPayload['sroItemSerialNo'] = trim($item['sroItemSerialNo']);
            }
            
            $result[] = $itemPayload;
        }
        
        return $result;
    }
    
    private function cleanNTNCNIC(string $value): string
    {
        return preg_replace('/[\s\-]/', '', $value);
    }
    
    private function formatRate(string $value): string
    {
        $value = trim($value);
        
        // Add % if not present
        if (!str_ends_with($value, '%')) {
            $value .= '%';
        }
        
        return $value;
    }
    
    private function formatDecimal($value, int $decimals = 2): float
    {
        if (is_string($value)) {
            $value = floatval($value);
        }
        
        return round((float) $value, $decimals);
    }
    
    public function buildValidationPayload(array $formData): array
    {
        // Validation payload has same structure as invoice payload
        return $this->buildInvoicePayload($formData);
    }
    
    public function buildInvoiceDbData(array $formData): array
    {
        return [
            'scenario_id' => $formData['scenarioId'] ?? '',
            'invoice_type' => $formData['invoiceType'],
            'invoice_date' => $formData['invoiceDate'],
            'seller_ntn' => $this->cleanNTNCNIC($formData['sellerNTNCNIC']),
            'seller_name' => trim($formData['sellerBusinessName']),
            'seller_province' => trim($formData['sellerProvince']),
            'seller_address' => trim($formData['sellerAddress']),
            'buyer_ntn' => $this->cleanNTNCNIC($formData['buyerNTNCNIC'] ?? ''),
            'buyer_name' => trim($formData['buyerBusinessName']),
            'buyer_province' => trim($formData['buyerProvince']),
            'buyer_address' => trim($formData['buyerAddress']),
            'buyer_reg_type' => $formData['buyerRegistrationType'],
            'fbr_invoice_no' => null,
            'status' => 'pending',
        ];
    }
    
    public function buildItemsDbData(int $invoiceId, array $items): array
    {
        $result = [];
        
        foreach ($items as $item) {
            $result[] = [
                'invoice_id' => $invoiceId,
                'hs_code' => trim($item['hsCode']),
                'product_description' => trim($item['productDescription']),
                'rate' => $this->formatRate($item['rate']),
                'uom' => trim($item['uoM']),
                'quantity' => $this->formatDecimal($item['quantity'], 4),
                'value_excl_st' => $this->formatDecimal($item['valueSalesExcludingST'], 2),
                'sales_tax' => $this->formatDecimal($item['salesTaxApplicable'], 2),
                'further_tax' => $this->formatDecimal($item['furtherTax'] ?? 0, 2),
                'extra_tax' => $this->formatDecimal($item['extraTax'] ?? 0, 2),
                'discount' => $this->formatDecimal($item['discount'] ?? 0, 2),
                'fed_payable' => $this->formatDecimal($item['fedPayable'] ?? 0, 2),
                'fixed_notified_value' => $this->formatDecimal($item['fixedNotifiedValueOrRetailPrice'] ?? 0, 2),
                'sales_tax_withheld' => $this->formatDecimal($item['salesTaxWithheldAtSource'] ?? 0, 2),
                'total_values' => $this->formatDecimal($item['totalValues'], 2),
                'sale_type' => trim($item['saleType']),
                'sro_schedule_no' => trim($item['sroScheduleNo'] ?? ''),
                'sro_item_serial_no' => trim($item['sroItemSerialNo'] ?? ''),
            ];
        }
        
        return $result;
    }
}
