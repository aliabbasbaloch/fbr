<?php

class Database
{
    private static ?PDO $connection = null;
    private static string $dbPath = __DIR__ . '/fbr_invoices.db';
    
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            try {
                self::$connection = new PDO('sqlite:' . self::$dbPath);
                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                
                // Enable foreign key constraints
                self::$connection->exec('PRAGMA foreign_keys = ON');
                
                // Initialize schema if tables don't exist
                self::initializeSchema();
            } catch (PDOException $e) {
                throw new PDOException("Database connection failed: " . $e->getMessage());
            }
        }
        
        return self::$connection;
    }
    
    private static function initializeSchema(): void
    {
        $schemaFile = __DIR__ . '/schema.sql';
        
        if (!file_exists($schemaFile)) {
            throw new RuntimeException("Schema file not found: {$schemaFile}");
        }
        
        $schema = file_get_contents($schemaFile);
        self::$connection->exec($schema);
    }
    
    public static function insertInvoice(array $data): int
    {
        $conn = self::getConnection();
        
        $sql = "INSERT INTO invoices (
            scenario_id, invoice_type, invoice_date, seller_ntn, seller_name, 
            seller_province, seller_address, buyer_ntn, buyer_name, buyer_province, 
            buyer_address, buyer_reg_type, fbr_invoice_no, status
        ) VALUES (
            :scenario_id, :invoice_type, :invoice_date, :seller_ntn, :seller_name,
            :seller_province, :seller_address, :buyer_ntn, :buyer_name, :buyer_province,
            :buyer_address, :buyer_reg_type, :fbr_invoice_no, :status
        )";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
        
        return (int) $conn->lastInsertId();
    }
    
    public static function insertInvoiceItem(array $data): int
    {
        $conn = self::getConnection();
        
        $sql = "INSERT INTO invoice_items (
            invoice_id, hs_code, product_description, rate, uom, quantity,
            value_excl_st, sales_tax, further_tax, extra_tax, discount,
            fed_payable, fixed_notified_value, sales_tax_withheld, total_values,
            sale_type, sro_schedule_no, sro_item_serial_no
        ) VALUES (
            :invoice_id, :hs_code, :product_description, :rate, :uom, :quantity,
            :value_excl_st, :sales_tax, :further_tax, :extra_tax, :discount,
            :fed_payable, :fixed_notified_value, :sales_tax_withheld, :total_values,
            :sale_type, :sro_schedule_no, :sro_item_serial_no
        )";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
        
        return (int) $conn->lastInsertId();
    }
    
    public static function insertApiLog(array $data): int
    {
        $conn = self::getConnection();
        
        $sql = "INSERT INTO api_logs (
            invoice_id, endpoint, http_method, request_body, response_body,
            http_status, duration_ms
        ) VALUES (
            :invoice_id, :endpoint, :http_method, :request_body, :response_body,
            :http_status, :duration_ms
        )";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
        
        return (int) $conn->lastInsertId();
    }
    
    public static function updateInvoiceStatus(int $invoiceId, string $status, ?string $fbrInvoiceNo = null): bool
    {
        $conn = self::getConnection();
        
        $sql = "UPDATE invoices SET status = :status";
        $params = ['status' => $status, 'id' => $invoiceId];
        
        if ($fbrInvoiceNo !== null) {
            $sql .= ", fbr_invoice_no = :fbr_invoice_no";
            $params['fbr_invoice_no'] = $fbrInvoiceNo;
        }
        
        $sql .= " WHERE id = :id";
        
        $stmt = $conn->prepare($sql);
        return $stmt->execute($params);
    }
    
    public static function getAllInvoices(int $limit = 50, int $offset = 0): array
    {
        $conn = self::getConnection();
        
        $sql = "SELECT * FROM invoices ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    public static function getInvoiceWithItems(int $invoiceId): ?array
    {
        $conn = self::getConnection();
        
        // Get invoice
        $sql = "SELECT * FROM invoices WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['id' => $invoiceId]);
        $invoice = $stmt->fetch();
        
        if (!$invoice) {
            return null;
        }
        
        // Get items
        $sql = "SELECT * FROM invoice_items WHERE invoice_id = :invoice_id";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['invoice_id' => $invoiceId]);
        $invoice['items'] = $stmt->fetchAll();
        
        return $invoice;
    }
    
    public static function getApiLogs(int $invoiceId): array
    {
        $conn = self::getConnection();
        
        $sql = "SELECT * FROM api_logs WHERE invoice_id = :invoice_id ORDER BY logged_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['invoice_id' => $invoiceId]);
        
        return $stmt->fetchAll();
    }
    
    public static function getAllApiLogs(int $limit = 100, int $offset = 0): array
    {
        $conn = self::getConnection();
        
        $sql = "SELECT * FROM api_logs ORDER BY logged_at DESC LIMIT :limit OFFSET :offset";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
}
