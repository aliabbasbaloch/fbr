# FBR Error Codes Quick Reference

## Common Sales Invoice Error Codes

### Registration & Identity Errors

| Code | Message | Cause | Solution |
|------|---------|-------|----------|
| 0001 | Seller not registered for sales tax | Seller NTN is invalid or not registered for ST | Verify seller NTN is correct and active with FBR |
| 0002 | Invalid Buyer Registration No or NTN | Buyer NTN/CNIC format is incorrect | Check NTN is 7/9 digits or CNIC is 13 digits |
| 0058 | Self-invoicing not allowed | Buyer and Seller NTN are identical | Use different NTN/CNIC for buyer and seller |

### Invoice Header Errors

| Code | Message | Cause | Solution |
|------|---------|-------|----------|
| 0003 | Provide proper invoice type | invoiceType field missing or invalid | Use "Sale Invoice" or "Debit Note" |
| 0005 | Provide date in valid format | invoiceDate not in YYYY-MM-DD format | Format date as YYYY-MM-DD (e.g., 2026-02-01) |

### Item-Level Errors

| Code | Message | Cause | Solution |
|------|---------|-------|----------|
| 0019 | Please provide HS Code | hsCode field is empty | Add valid HS Code for each item |
| 0020 | Please provide Rate | rate field is empty or mismatched | Add tax rate (e.g., "18%") |
| 0046 | Provide rate | Rate missing in item-level validation | Ensure rate is specified for each item |
| 0052 | Please provide valid HS Code | HS Code doesn't match the selected sale type | Verify HS Code is valid for the sale type |

### Tax Calculation Errors

| Code | Message | Cause | Solution |
|------|---------|-------|----------|
| 0104 | Calculated percentage sales tax does not match | salesTaxApplicable ≠ (valueSalesExcludingST × rate / 100) | Verify: Sales Tax = Value × Rate / 100 (rounded to 2 decimals) |

## HTTP Status Codes

| Code | Meaning | Action Required |
|------|---------|----------------|
| 200 | OK - Request processed | Check validationResponse.statusCode for invoice validation status |
| 401 | Unauthorized | Bearer token is missing, invalid, or expired - verify token in .env |
| 500 | Internal Server Error | FBR-side issue - log error and retry after delay |

## Validation Response Status Codes

| Code | Status | Meaning |
|------|--------|---------|
| 00 | Valid | Invoice accepted successfully |
| 01 | Invalid | Invoice rejected - check error field for details |

## Common Validation Rules

### NTN/CNIC Format
- **7-digit NTN:** `1234567`
- **9-digit NTN:** `123456789`
- **13-digit CNIC:** `1234567890123`

### Date Format
- **Invoice Date:** `YYYY-MM-DD` (e.g., `2026-02-01`)
- **Must not be in the future**

### Tax Rate Format
- **With percent sign:** `18%`
- **Decimal rates:** `17.5%`

### Sales Tax Calculation
```
Sales Tax = (Value Excluding ST × Rate) / 100
Total Value = Value Excluding ST + Sales Tax

Example:
Value Excl ST: 100000.00
Rate: 18%
Sales Tax: (100000 × 18) / 100 = 18000.00
Total: 100000 + 18000 = 118000.00
```

## Sandbox Scenarios Quick Reference

| ID | Description | Buyer Type | Sale Type |
|----|-------------|------------|-----------|
| SN001 | Standard rate to registered | Registered | Goods at Standard Rate |
| SN002 | Standard rate to unregistered | Unregistered | Goods at Standard Rate |
| SN005 | Reduced rate sale | Registered | Goods at Reduced Rate |
| SN006 | Exempt goods | Registered | Exempt Goods |
| SN007 | Zero rated | Registered | Goods at zero-rate |
| SN008 | 3rd schedule goods | Registered | 3rd Schedule Goods |
| SN010 | Telecom services | Registered | Telecommunication services |
| SN017 | FED in ST mode | Registered | Goods (FED in ST Mode) |
| SN019 | Services | Registered | Services |
| SN026 | Retailer to consumer | Unregistered | Goods at Standard Rate |

## Troubleshooting Tips

### Token Issues (401 Error)
1. Check `.env` file exists
2. Verify `FBR_BEARER_TOKEN` is set
3. Ensure no spaces around the token
4. Confirm token is valid for the environment (sandbox/production)

### Tax Calculation Mismatch (0104)
1. Use auto-calculation feature in the form
2. Round to 2 decimal places: `round($value * $rate / 100, 2)`
3. Allow 0.01 tolerance for rounding differences

### Self-Invoicing Error (0058)
1. Verify Seller NTN ≠ Buyer NTN
2. Check for copy-paste errors
3. For testing, use different test NTNs

### Invalid HS Code (0052)
1. Verify HS Code matches sale type
2. Check format: `####.####` (e.g., `0101.2100`)
3. Use reference API to get valid codes

## Testing Checklist

Before submitting:
- [ ] All required fields filled
- [ ] NTN/CNIC format correct (7, 9, or 13 digits)
- [ ] Invoice date not in future
- [ ] Buyer NTN ≠ Seller NTN
- [ ] HS Code provided for all items
- [ ] Tax rate specified for all items
- [ ] Sales tax calculation correct
- [ ] At least one item in invoice
- [ ] Scenario ID selected (Sandbox only)

## Support Resources

- **API Documentation:** FBR PRAL DI API v1.12
- **FBR Portal:** https://e.fbr.gov.pk
- **Technical Support:** Contact PRAL representative
- **Sandbox Token:** Request from PRAL during onboarding

---

**Last Updated:** February 1, 2026  
**Version:** 1.0
