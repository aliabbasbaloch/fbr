-- Table: invoices
CREATE TABLE IF NOT EXISTS invoices (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    scenario_id TEXT NOT NULL,
    invoice_type TEXT NOT NULL,
    invoice_date TEXT NOT NULL,
    seller_ntn TEXT NOT NULL,
    seller_name TEXT NOT NULL,
    seller_province TEXT NOT NULL,
    seller_address TEXT NOT NULL,
    buyer_ntn TEXT,
    buyer_name TEXT NOT NULL,
    buyer_province TEXT NOT NULL,
    buyer_address TEXT NOT NULL,
    buyer_reg_type TEXT NOT NULL,
    fbr_invoice_no TEXT,
    status TEXT NOT NULL DEFAULT 'pending',
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);

-- Table: invoice_items
CREATE TABLE IF NOT EXISTS invoice_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    invoice_id INTEGER NOT NULL,
    hs_code TEXT NOT NULL,
    product_description TEXT NOT NULL,
    rate TEXT NOT NULL,
    uom TEXT NOT NULL,
    quantity REAL NOT NULL,
    value_excl_st REAL NOT NULL,
    sales_tax REAL NOT NULL,
    further_tax REAL DEFAULT 0,
    extra_tax REAL DEFAULT 0,
    discount REAL DEFAULT 0,
    fed_payable REAL DEFAULT 0,
    fixed_notified_value REAL DEFAULT 0,
    sales_tax_withheld REAL DEFAULT 0,
    total_values REAL NOT NULL,
    sale_type TEXT NOT NULL,
    sro_schedule_no TEXT,
    sro_item_serial_no TEXT,
    FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
);

-- Table: api_logs
CREATE TABLE IF NOT EXISTS api_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    invoice_id INTEGER,
    endpoint TEXT NOT NULL,
    http_method TEXT NOT NULL,
    request_body TEXT,
    response_body TEXT,
    http_status INTEGER,
    duration_ms INTEGER,
    logged_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE SET NULL
);

-- Create indexes for better query performance
CREATE INDEX IF NOT EXISTS idx_invoices_status ON invoices(status);
CREATE INDEX IF NOT EXISTS idx_invoices_fbr_invoice_no ON invoices(fbr_invoice_no);
CREATE INDEX IF NOT EXISTS idx_invoice_items_invoice_id ON invoice_items(invoice_id);
CREATE INDEX IF NOT EXISTS idx_api_logs_invoice_id ON api_logs(invoice_id);
CREATE INDEX IF NOT EXISTS idx_api_logs_logged_at ON api_logs(logged_at);
