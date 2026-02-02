# FBR Digital Invoicing (DI) System - Core PHP Demo

A minimal, self-contained Core PHP web application for creating and submitting sales invoices to Pakistan's Federal Board of Revenue (FBR) via the PRAL Digital Invoicing (DI) API v1.12.

**Version:** 1.0  
**Date:** February 1, 2026  
**Environment:** Sandbox (with Production upgrade path)

---

## 📋 Table of Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Project Structure](#project-structure)
- [API Integration](#api-integration)
- [Database Schema](#database-schema)
- [Validation Rules](#validation-rules)
- [Sandbox Testing](#sandbox-testing)
- [Troubleshooting](#troubleshooting)
- [Security Notes](#security-notes)
- [Future Enhancements](#future-enhancements)

---

## ✨ Features

### Core Functionality
- ✅ **Invoice Creation Form** - User-friendly multi-section form with FBR-compliant fields
- ✅ **Server-side Validation** - Comprehensive validation before API submission
- ✅ **FBR API Integration** - Real-time submission to FBR Sandbox/Production
- ✅ **Response Handling** - Clear display of success/error messages
- ✅ **Audit Logging** - Complete request/response logging in SQLite database
- ✅ **Submission History** - View all past submissions with detailed logs

### Technical Highlights
- 🚀 **Zero Framework Dependencies** - Pure Core PHP 8.1+
- 💾 **SQLite Database** - File-based, no server required
- 🔒 **Secure Token Management** - Bearer token stored in .env file
- 🔄 **Automatic Retry Logic** - Handles transient API failures
- 📊 **Dynamic Item Addition** - Add/remove invoice items on the fly
- 🧮 **Auto Tax Calculation** - Real-time sales tax computation

---

## 📦 Requirements

### Server Requirements
- **PHP:** 8.1 or higher
- **Extensions:**
  - `curl` - For HTTP API calls
  - `pdo_sqlite` - For database operations
  - `json` - For JSON encoding/decoding
  - `mbstring` - For string operations

### Client Requirements
- Modern web browser (Chrome, Firefox, Safari, Edge)
- JavaScript enabled

### Environment
- **Development:** XAMPP, WAMP, LAMP, or PHP built-in server
- **Production:** Apache/Nginx with PHP-FPM

---

## 🚀 Installation

### 1. Clone/Download the Project

```bash
cd c:\xampp\htdocs
# Or download and extract the FBR folder
```

### 2. Verify PHP Version

```bash
php -v
# Should show PHP 8.1 or higher
```

### 3. Check Required Extensions

```bash
php -m | findstr "curl pdo_sqlite json mbstring"
```

All four extensions should be listed.

### 4. Set Up Environment File

```bash
cd c:\xampp\htdocs\FBR
copy .env.example .env
```

Edit `.env` and add your FBR Bearer token:

```env
FBR_ENVIRONMENT=sandbox
FBR_BEARER_TOKEN=your_actual_sandbox_token_here
APP_DEBUG=true
APP_TIMEZONE=Asia/Karachi
```

### 5. Set Permissions

Ensure the `db/` folder is writable:

```bash
# Windows - usually no action needed
# Linux/Mac:
chmod 755 db/
```

### 6. Initialize Database

The database will be automatically created when you first access the application. The schema is applied from `db/schema.sql`.

### 7. Start the Server

#### Using XAMPP
1. Place the project in `C:\xampp\htdocs\FBR`
2. Start Apache from XAMPP Control Panel
3. Open browser: `http://localhost/FBR`

#### Using PHP Built-in Server
```bash
cd c:\xampp\htdocs\FBR
php -S localhost:8000
```
Open browser: `http://localhost:8000`

---

## ⚙️ Configuration

### Bearer Token Setup

1. **Obtain Token:**
   - Sandbox: Contact PRAL for test token during onboarding
   - Production: Use your 5-year validity production token

2. **Update .env:**
   ```env
   FBR_BEARER_TOKEN=your_actual_token_here
   ```

3. **Never commit `.env` to version control**

### Environment Switching

To switch from Sandbox to Production:

```env
FBR_ENVIRONMENT=production
```

The API endpoints will automatically update in `api/config.php`.

### API Timeout Configuration

In `api/config.php`:

```php
define('FBR_API_TIMEOUT', 30); // seconds
define('FBR_API_RETRY_ATTEMPTS', 3);
define('FBR_API_RETRY_DELAY', 1000); // milliseconds
```

---

## 📖 Usage

### Creating an Invoice

1. **Open the Application**
   - Navigate to `http://localhost/FBR` or your configured URL

2. **Fill Invoice Information**
   - Select Invoice Type (Sale Invoice or Debit Note)
   - Choose Invoice Date (cannot be in future)
   - Select Sandbox Scenario (for Sandbox environment)

3. **Enter Seller Information**
   - NTN/CNIC (7, 9, or 13 digits)
   - Business Name
   - Province (from dropdown)
   - Complete Address

4. **Enter Buyer Information**
   - Registration Type (Registered/Unregistered)
   - NTN/CNIC (required if Registered)
   - Business/Person Name
   - Province
   - Address

5. **Add Invoice Items**
   - HS Code (e.g., 0101.2100)
   - Product Description
   - Sale Type
   - Tax Rate (sales tax will auto-calculate)
   - UOM (Unit of Measure)
   - Quantity
   - Value Excluding ST
   - Click "+ Add Another Item" for multiple items

6. **Optional Tax Fields**
   - Expand "Optional Tax Fields" to add:
     - Fixed/Notified Value
     - ST Withheld at Source
     - Extra Tax, Further Tax
     - FED Payable
     - Discount
     - SRO details

7. **Submit or Validate**
   - **✓ Validate Only:** Check for errors without submitting
   - **📤 Submit Invoice:** Post to FBR and get invoice number

### Viewing History

1. Click "📋 View History" from form or result page
2. See all past submissions with status
3. Click "View Details" to see:
   - Full invoice details
   - Item breakdown
   - API call logs with request/response

---

## 📁 Project Structure

```
c:\xampp\htdocs\FBR/
├── index.php                  # Entry point – renders invoice form
├── submit.php                 # Handles form POST, validates, calls API
├── history.php                # Submission history and audit logs
├── .env                       # Environment configuration (DO NOT COMMIT)
├── .env.example               # Example environment file
├── .gitignore                 # Git ignore rules
├── README.md                  # This file
│
├── api/
│   ├── FBRClient.php          # cURL wrapper for FBR endpoints
│   └── config.php             # API URLs, Bearer token, env flag
│
├── lib/
│   ├── Validator.php          # Server-side validation rules
│   └── PayloadBuilder.php     # Assembles JSON body from POST data
│
├── db/
│   ├── Database.php           # PDO SQLite wrapper
│   ├── schema.sql             # Table definitions
│   └── fbr_invoices.db        # SQLite database file (auto-created)
│
├── views/
│   ├── form.php               # Invoice form partial
│   └── result.php             # Success / error display partial
│
└── assets/
    ├── style.css              # Main stylesheet
    └── script.js              # Client-side JavaScript
```

---

## 🔌 API Integration

### Endpoints Used

| Purpose | Method | Sandbox URL |
|---------|--------|-------------|
| Post Invoice | POST | `https://gw.fbr.gov.pk/di_data/v1/di/postinvoicedata_sb` |
| Validate Invoice | POST | `https://gw.fbr.gov.pk/di_data/v1/di/validateinvoicedata_sb` |
| Get Provinces | GET | `https://gw.fbr.gov.pk/pdi/v1/provinces` |
| Get HS Codes | GET | `https://gw.fbr.gov.pk/pdi/v1/itemdesccode` |
| Get UOM List | GET | `https://gw.fbr.gov.pk/pdi/v1/uom` |
| Get Sale Types | GET | `https://gw.fbr.gov.pk/pdi/v2/SaleTypeToRate` |

### Request Headers

```
Authorization: Bearer <YOUR_BEARER_TOKEN>
Content-Type: application/json
Accept: application/json
```

### Invoice Payload Structure

```json
{
  "invoiceType": "Sale Invoice",
  "invoiceDate": "2026-02-01",
  "sellerNTNCNIC": "1234567",
  "sellerBusinessName": "ABC Traders",
  "sellerProvince": "Punjab",
  "sellerAddress": "123 Main St, Lahore",
  "buyerNTNCNIC": "7654321",
  "buyerBusinessName": "XYZ Corporation",
  "buyerProvince": "Sindh",
  "buyerAddress": "456 Market Rd, Karachi",
  "buyerRegistrationType": "Registered",
  "scenarioId": "SN001",
  "Items": [
    {
      "hsCode": "0101.2100",
      "productDescription": "Live horses",
      "rate": "18%",
      "uoM": "Pieces",
      "quantity": 10.0000,
      "valueSalesExcludingST": 100000.00,
      "salesTaxApplicable": 18000.00,
      "totalValues": 118000.00,
      "fixedNotifiedValueOrRetailPrice": 0.00,
      "salesTaxWithheldAtSource": 0.00,
      "extraTax": 0.00,
      "furtherTax": 0.00,
      "saleType": "Goods at Standard Rate (default)"
    }
  ]
}
```

### Success Response

```json
{
  "invoiceNumber": "7000007DI1747119701593",
  "dated": "2026-02-01 12:01:41",
  "validationResponse": {
    "statusCode": "00",
    "status": "Valid",
    "error": "",
    "invoiceStatuses": [
      {
        "itemSNo": "1",
        "statusCode": "00",
        "status": "Valid",
        "invoiceNo": "7000007DI1747119701593-1"
      }
    ]
  }
}
```

### Error Response

```json
{
  "dated": "2026-02-01 13:09:05",
  "validationResponse": {
    "statusCode": "01",
    "status": "Invalid",
    "errorCode": "0052",
    "error": "Provide proper HS Code with invoice no. null",
    "invoiceStatuses": null
  }
}
```

---

## 🗄️ Database Schema

### Table: `invoices`

Stores invoice headers.

| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER PK | Local unique identifier |
| scenario_id | TEXT | FBR Scenario ID used |
| invoice_type | TEXT | Sale Invoice / Debit Note |
| invoice_date | TEXT | YYYY-MM-DD |
| seller_ntn | TEXT | Seller NTN or CNIC |
| seller_name | TEXT | Seller business name |
| buyer_ntn | TEXT | Buyer NTN or CNIC |
| buyer_name | TEXT | Buyer business name |
| buyer_reg_type | TEXT | Registered / Unregistered |
| fbr_invoice_no | TEXT | Invoice number assigned by FBR |
| status | TEXT | pending / success / error |
| created_at | TEXT | Record creation timestamp |

### Table: `invoice_items`

Stores line items for each invoice.

| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER PK | Auto-increment item row ID |
| invoice_id | INTEGER FK | References invoices(id) |
| hs_code | TEXT | HS Code of the product |
| product_description | TEXT | Product description |
| rate | TEXT | Tax rate string |
| uom | TEXT | Unit of Measure |
| quantity | REAL | Quantity (4 decimal places) |
| value_excl_st | REAL | Sales value excluding ST |
| sales_tax | REAL | Sales tax applicable |
| total_values | REAL | Total value including tax |
| sale_type | TEXT | Sale type descriptor |

### Table: `api_logs`

Stores all API interactions for audit.

| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER PK | Auto-increment log ID |
| invoice_id | INTEGER FK | References invoices(id) |
| endpoint | TEXT | Full API URL called |
| http_method | TEXT | POST / GET |
| request_body | TEXT | Full JSON request payload |
| response_body | TEXT | Full JSON response from FBR |
| http_status | INTEGER | HTTP status code received |
| duration_ms | INTEGER | Response time in milliseconds |
| logged_at | TEXT | Timestamp of the API call |

---

## ✅ Validation Rules

### Invoice Header

- **Invoice Type:** Required, must be "Sale Invoice" or "Debit Note"
- **Invoice Date:** Required, YYYY-MM-DD format, not in future
- **Scenario ID:** Required for Sandbox environment

### Seller/Buyer Information

- **NTN/CNIC:** Required, must be 7 or 9 digits (NTN) or 13 digits (CNIC)
- **Business Name:** Required, minimum 3 characters
- **Province:** Required, must match FBR province list
- **Address:** Required, minimum 10 characters
- **Registration Type:** Required, "Registered" or "Unregistered"

### Invoice Items

- **HS Code:** Required
- **Product Description:** Required, minimum 3 characters
- **Rate:** Required, valid percentage format
- **UOM:** Required
- **Quantity:** Required, non-negative number
- **Value Excluding ST:** Required, non-negative
- **Sales Tax:** Required, must equal (Value × Rate / 100)
- **Total Values:** Required, must equal (Value + Sales Tax)

### Business Rules

- ❌ Self-invoicing not allowed (Buyer and Seller NTN cannot be identical)
- ❌ At least one invoice item required
- ✅ Sales tax calculation auto-validated with 0.01 tolerance

---

## 🧪 Sandbox Testing

### Available Scenarios

| Scenario ID | Description | Sale Type |
|-------------|-------------|-----------|
| SN001 | Goods at standard rate to registered buyers | Goods at Standard Rate (default) |
| SN002 | Goods at standard rate to unregistered buyers | Goods at Standard Rate (default) |
| SN005 | Reduced rate sale | Goods at Reduced Rate |
| SN006 | Exempt goods sale | Exempt Goods |
| SN007 | Zero rated sale | Goods at zero-rate |
| SN008 | Sale of 3rd schedule goods | 3rd Schedule Goods |
| SN010 | Telecom services | Telecommunication services |
| SN017 | Goods where FED is in ST mode | Goods (FED in ST Mode) |
| SN019 | Services rendered | Services |
| SN026 | Sale to End Consumer by retailers | Goods at Standard Rate (default) |

### Testing Steps

1. **Select Scenario:** Choose from dropdown (e.g., SN001)
2. **Fill Form:** Use test data matching the scenario
3. **Submit:** Invoice posts to Sandbox
4. **Review Response:** Check invoice number and status
5. **View Logs:** See full request/response in History page

### Sample Test Data (SN001)

```
Seller NTN: 1234567
Seller Name: Test Seller Ltd
Buyer NTN: 7654321
Buyer Name: Test Buyer Corp
HS Code: 0101.2100
Product: Live horses
Rate: 18%
UOM: Pieces
Quantity: 10
Value Excl ST: 100000
```

---

## 🔧 Troubleshooting

### Common Errors

#### 1. Error 0001: Seller not registered for sales tax
**Cause:** Seller NTN is invalid or not ST-registered  
**Fix:** Verify NTN is correct and registered for Sales Tax

#### 2. Error 0052: Provide proper HS Code
**Cause:** HS Code doesn't match selected sale type  
**Fix:** Check HS Code format and ensure it's valid for the sale type

#### 3. Error 0058: Self-invoicing not allowed
**Cause:** Buyer and Seller NTN are identical  
**Fix:** Use different NTN/CNIC for buyer

#### 4. Error 0104: Sales tax calculation mismatch
**Cause:** salesTaxApplicable ≠ (valueSalesExcludingST × rate / 100)  
**Fix:** Use auto-calculation or verify math manually

#### 5. HTTP 401: Unauthorized
**Cause:** Bearer token missing, invalid, or expired  
**Fix:** Check `.env` file and verify token is correct

#### 6. HTTP 500: Internal Server Error
**Cause:** FBR server issue  
**Fix:** Wait and retry; check API status

### Database Issues

#### Database file not writable
```bash
# Windows: Check folder permissions
# Linux/Mac:
chmod 755 db/
chmod 666 db/fbr_invoices.db
```

#### Reset database
```bash
cd db/
del fbr_invoices.db
# Database will be recreated on next access
```

### API Connection Issues

#### cURL error: SSL certificate problem
```php
// Temporary fix for development only:
// In api/FBRClient.php, line ~140:
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // NOT for production!
```

#### Timeout errors
Increase timeout in `api/config.php`:
```php
define('FBR_API_TIMEOUT', 60); // Increase to 60 seconds
```

---

## 🔒 Security Notes

### Critical Security Practices

1. **Bearer Token Protection**
   - ✅ Store in `.env` file only
   - ❌ Never hard-code in source
   - ❌ Never commit `.env` to Git
   - ✅ Add `.env` to `.gitignore`

2. **HTTPS Enforcement**
   - Use HTTPS in production
   - SSL certificate validation enabled by default

3. **Input Validation**
   - All user input validated server-side
   - SQL injection protected via PDO prepared statements
   - XSS protected via `htmlspecialchars()` in views

4. **Database Security**
   - SQLite file should not be web-accessible
   - Place `db/` folder outside web root if possible

5. **Production Checklist**
   - [ ] Set `APP_DEBUG=false` in `.env`
   - [ ] Use real Bearer token
   - [ ] Enable HTTPS
   - [ ] Set proper file permissions
   - [ ] Review error logging configuration

---

## 🚀 Future Enhancements

### Phase 2 Features
- [ ] Purchase Invoice support
- [ ] Debit/Credit Note handling
- [ ] QR code generation
- [ ] PDF invoice generation
- [ ] Multi-user authentication
- [ ] Role-based access control

### Technical Improvements
- [ ] Caching for reference API data
- [ ] Background job queue for submissions
- [ ] Email notifications
- [ ] Webhook support for FBR updates
- [ ] RESTful API for integration
- [ ] Docker containerization

---

## 📄 License

This is a demonstration project for educational purposes. Adapt as needed for your organization's requirements.

---

## 📞 Support

For FBR API-related queries:
- **PRAL Support:** Contact your PRAL representative
- **FBR Portal:** [https://e.fbr.gov.pk](https://e.fbr.gov.pk)

For technical issues with this demo:
- Review this README
- Check the [Troubleshooting](#troubleshooting) section
- Examine API logs in the History page

---

## 📝 Changelog

### Version 1.0 - February 1, 2026
- Initial release
- Sale Invoice submission to Sandbox
- Complete validation layer
- Audit logging
- Submission history page

---

**Built with ❤️ in Core PHP | FBR Digital Invoicing Demo | 2026**
