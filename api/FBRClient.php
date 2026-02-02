<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../db/Database.php';

class FBRClient
{
    private string $bearerToken;
    private int $timeout;
    private int $retryAttempts;
    private int $retryDelay;
    
    public function __construct(?string $bearerToken = null)
    {
        $this->bearerToken = $bearerToken ?? FBR_BEARER_TOKEN;
        $this->timeout = FBR_API_TIMEOUT;
        $this->retryAttempts = FBR_API_RETRY_ATTEMPTS;
        $this->retryDelay = FBR_API_RETRY_DELAY;
    }
    
    public function postInvoice(array $invoiceData, ?int $invoiceId = null): array
    {
        $endpoint = getFBREndpoint('post_invoice');
        return $this->makeRequest('POST', $endpoint, $invoiceData, $invoiceId);
    }
    
    public function validateInvoice(array $invoiceData, ?int $invoiceId = null): array
    {
        $endpoint = getFBREndpoint('validate_invoice');
        return $this->makeRequest('POST', $endpoint, $invoiceData, $invoiceId);
    }
    
    public function getProvinces(): array
    {
        $endpoint = getFBREndpoint('provinces');
        return $this->makeRequest('GET', $endpoint);
    }
    
    public function getHSCodes(): array
    {
        $endpoint = getFBREndpoint('hs_codes');
        return $this->makeRequest('GET', $endpoint);
    }
    
    public function getUOMList(): array
    {
        $endpoint = getFBREndpoint('uom_list');
        return $this->makeRequest('GET', $endpoint);
    }
    
    public function getSaleTypes(): array
    {
        $endpoint = getFBREndpoint('sale_types');
        return $this->makeRequest('GET', $endpoint);
    }
    
    public function getRegistrationType(string $ntn): array
    {
        $endpoint = getFBREndpoint('registration_type') . "?ntn={$ntn}";
        return $this->makeRequest('GET', $endpoint);
    }
    
    private function makeRequest(
        string $method,
        string $url,
        ?array $data = null,
        ?int $invoiceId = null
    ): array {
        $startTime = microtime(true);
        $attempt = 0;
        $lastError = null;
        
        while ($attempt < $this->retryAttempts) {
            $attempt++;
            
            try {
                $response = $this->executeCurlRequest($method, $url, $data);
                
                // Calculate duration
                $duration = (int) ((microtime(true) - $startTime) * 1000);
                
                // Log the API call
                $this->logApiCall(
                    $invoiceId,
                    $url,
                    $method,
                    $data,
                    $response['body'],
                    $response['http_code'],
                    $duration
                );
                
                // Parse response
                $result = $this->parseResponse($response);
                $result['duration_ms'] = $duration;
                
                // If successful or client error (4xx), don't retry
                if ($response['http_code'] < 500) {
                    return $result;
                }
                
                $lastError = $result;
                
            } catch (Exception $e) {
                $lastError = [
                    'success' => false,
                    'error' => $e->getMessage(),
                    'http_code' => 0,
                ];
            }
            
            // Retry delay with exponential backoff
            if ($attempt < $this->retryAttempts) {
                usleep($this->retryDelay * $attempt * 1000);
            }
        }
        
        // All retries failed
        return $lastError ?? [
            'success' => false,
            'error' => 'Maximum retry attempts reached',
            'http_code' => 0,
        ];
    }
    
    private function executeCurlRequest(string $method, string $url, ?array $data = null): array
    {
        $ch = curl_init();
        
        // Common cURL options
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->bearerToken,
                'Content-Type: application/json',
                'Accept: application/json',
            ],
        ]);
        
        // Method-specific options
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if ($data !== null) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            }
        }
        
        // Execute request
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        
        curl_close($ch);
        
        if ($response === false) {
            throw new Exception("cURL error: {$curlError}");
        }
        
        return [
            'body' => $response,
            'http_code' => $httpCode,
        ];
    }
    
    private function parseResponse(array $response): array
    {
        $httpCode = $response['http_code'];
        $body = $response['body'];
        
        // Try to decode JSON
        $data = json_decode($body, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'success' => false,
                'error' => 'Invalid JSON response from FBR',
                'http_code' => $httpCode,
                'raw_response' => $body,
            ];
        }
        
        // Handle HTTP status codes
        if ($httpCode === 401) {
            return [
                'success' => false,
                'error' => 'Unauthorized: Bearer token is missing, invalid, or expired',
                'http_code' => $httpCode,
                'data' => $data,
            ];
        }
        
        if ($httpCode === 500) {
            return [
                'success' => false,
                'error' => 'FBR server error: Please try again later',
                'http_code' => $httpCode,
                'data' => $data,
            ];
        }
        
        if ($httpCode !== 200) {
            return [
                'success' => false,
                'error' => "HTTP error {$httpCode}",
                'http_code' => $httpCode,
                'data' => $data,
            ];
        }
        
        // Check for validation response (invoice endpoints)
        if (isset($data['validationResponse'])) {
            $validation = $data['validationResponse'];
            $isValid = isset($validation['statusCode']) && $validation['statusCode'] === '00';
            
            return [
                'success' => $isValid,
                'error' => $isValid ? null : ($validation['error'] ?? 'Validation failed'),
                'error_code' => $validation['errorCode'] ?? null,
                'http_code' => $httpCode,
                'data' => $data,
                'invoice_number' => $data['invoiceNumber'] ?? null,
                'dated' => $data['dated'] ?? null,
                'validation_response' => $validation,
            ];
        }
        
        // Successful response (reference data endpoints)
        return [
            'success' => true,
            'error' => null,
            'http_code' => $httpCode,
            'data' => $data,
        ];
    }
    
    private function logApiCall(
        ?int $invoiceId,
        string $endpoint,
        string $method,
        ?array $requestData,
        string $responseBody,
        int $httpStatus,
        int $duration
    ): void {
        try {
            Database::insertApiLog([
                'invoice_id' => $invoiceId,
                'endpoint' => $endpoint,
                'http_method' => $method,
                'request_body' => $requestData ? json_encode($requestData, JSON_PRETTY_PRINT) : null,
                'response_body' => $responseBody,
                'http_status' => $httpStatus,
                'duration_ms' => $duration,
            ]);
        } catch (Exception $e) {
            // Log to error log if database logging fails
            error_log("Failed to log API call: " . $e->getMessage());
        }
    }
}
