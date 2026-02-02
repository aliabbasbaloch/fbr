# Quick Start Guide - FBR Digital Invoicing Demo

Get up and running in 5 minutes!

## Prerequisites

- PHP 8.1+ installed
- XAMPP or any web server (optional - can use PHP built-in server)
- FBR Sandbox Bearer Token (get from PRAL)

## Installation (3 Steps)

### 1. Configure Environment

```bash
# Copy environment file
copy .env.example .env

# Edit .env and add your token
notepad .env
```

Update this line:
```
FBR_BEARER_TOKEN=your_actual_sandbox_token_here
```

### 2. Run Setup Check (Optional)

```bash
setup.bat
```

This verifies PHP version and extensions.

### 3. Start Server

#### Option A: XAMPP
1. Place project in `C:\xampp\htdocs\FBR`
2. Start Apache from XAMPP Control Panel
3. Open: `http://localhost/FBR`

#### Option B: PHP Built-in Server
```bash
cd c:\xampp\htdocs\FBR
php -S localhost:8000
```
Open: `http://localhost:8000`

## First Invoice (Test in Sandbox)

### Sample Data for SN001

**Invoice Info:**
- Type: `Sale Invoice`
- Date: `Today's date`
- Scenario: `SN001`

**Seller:**
- NTN: `1234567`
- Name: `Test Seller Ltd`
- Province: `Punjab`
- Address: `123 Main Street, Lahore`

**Buyer:**
- Registration: `Registered`
- NTN: `7654321`
- Name: `Test Buyer Corp`
- Province: `Sindh`
- Address: `456 Market Road, Karachi`

**Item 1:**
- HS Code: `0101.2100`
- Description: `Live horses`
- Sale Type: `Goods at Standard Rate (default)`
- Rate: `18%`
- UOM: `Pieces`
- Quantity: `10`
- Value Excl ST: `100000`

The form will auto-calculate:
- Sales Tax: `18000`
- Total: `118000`

Click **Submit Invoice** and you should get a success response with FBR invoice number!

## Common Commands

### Check PHP Version
```bash
php -v
```

### Check Extensions
```bash
php -m
```

### Start Development Server
```bash
php -S localhost:8000
```

### View Database
```bash
# Download SQLite Browser: https://sqlitebrowser.org/
# Open: db/fbr_invoices.db
```

## Project Structure Overview

```
FBR/
├── index.php           → Form page
├── submit.php          → Handles submission
├── history.php         → View past submissions
├── .env                → Your config (DO NOT COMMIT)
├── api/
│   ├── config.php      → API settings
│   └── FBRClient.php   → API wrapper
├── lib/
│   ├── Validator.php   → Validation rules
│   └── PayloadBuilder.php → JSON builder
├── db/
│   ├── Database.php    → DB wrapper
│   └── schema.sql      → Tables
└── views/
    ├── form.php        → Invoice form
    └── result.php      → Result display
```

## Testing Checklist

✅ PHP 8.1+ installed  
✅ Extensions: curl, pdo_sqlite, json, mbstring  
✅ `.env` file created with Bearer token  
✅ Server running  
✅ Browser opens form  
✅ Can select provinces/UOM from dropdowns  
✅ Can add/remove items  
✅ Sales tax auto-calculates  
✅ Submit shows result page  
✅ History page shows submission  

## Troubleshooting

### Form doesn't load
- Check if server is running
- Verify URL is correct
- Check PHP error log

### Dropdowns empty
- Check internet connection (needs FBR API)
- Bearer token might be invalid
- Fallback data should still work

### 401 Unauthorized
- Check `.env` file exists
- Verify Bearer token is correct
- No spaces around token

### Sales tax not calculating
- Ensure JavaScript is enabled
- Check browser console for errors
- Manual entry still works

### Database errors
- Ensure `db/` folder is writable
- Check PHP has SQLite extension
- Try deleting `db/fbr_invoices.db` to reset

## Next Steps

1. **Review Response:** Check the result page for FBR invoice number
2. **View History:** Click "View History" to see your submission
3. **Check Logs:** Click "View Details" on any invoice to see API logs
4. **Test Validation:** Use "Validate Only" button to test without submitting
5. **Try Other Scenarios:** Test SN002, SN005, etc.

## Documentation

- **Full Docs:** [README.md](README.md)
- **Error Codes:** [ERROR_CODES.md](ERROR_CODES.md)
- **FBR API:** PRAL DI API v1.12 documentation

## Support

**Questions?**
- Check [README.md](README.md) for detailed documentation
- Review [ERROR_CODES.md](ERROR_CODES.md) for error explanations
- Examine API logs in History page

**API Issues?**
- Contact your PRAL representative
- Visit FBR portal: https://e.fbr.gov.pk

---

**Ready to start?** Run `setup.bat` now!
