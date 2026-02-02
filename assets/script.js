let itemCount = 1;

document.addEventListener('DOMContentLoaded', function() {
    const invoiceType = document.getElementById('invoiceType');
    if (invoiceType) {
        invoiceType.addEventListener('change', toggleInvoiceRefNo);
        toggleInvoiceRefNo();
    }

    const buyerRegType = document.getElementById('buyerRegistrationType');
    if (buyerRegType) {
        buyerRegType.addEventListener('change', toggleBuyerNTN);
        toggleBuyerNTN();
    }

    attachItemCalculators();

    const existingItems = document.querySelectorAll('.item-card');
    itemCount = existingItems.length;
});

function toggleInvoiceRefNo() {
    const invoiceType = document.getElementById('invoiceType');
    const refNoRow = document.getElementById('invoiceRefNoRow');
    const refNoInput = document.getElementById('invoiceRefNo');

    if (invoiceType && refNoRow) {
        if (invoiceType.value === 'Debit Note') {
            refNoRow.style.display = 'block';
            if (refNoInput) refNoInput.required = true;
        } else {
            refNoRow.style.display = 'none';
            if (refNoInput) refNoInput.required = false;
        }
    }
}

function toggleBuyerNTN() {
    const regType = document.getElementById('buyerRegistrationType');
    const ntnGroup = document.getElementById('buyerNTNGroup');
    const ntnInput = document.getElementById('buyerNTNCNIC');

    if (regType && ntnInput) {
        if (regType.value === 'Registered') {
            if (ntnGroup) ntnGroup.style.display = 'block';
            ntnInput.required = true;
        } else {
            if (ntnGroup) ntnGroup.style.display = 'block';
            ntnInput.required = false;
        }
    }
}

function addItem() {
    const container = document.getElementById('itemsContainer');
    if (!container) return;

    const newIndex = itemCount;
    itemCount++;

    const itemHTML = `
        <div class="item-card" data-item-index="${newIndex}">
            <div class="item-header">
                <h3>Item #<span class="item-number">${itemCount}</span></h3>
                <button type="button" class="btn-remove-item" onclick="removeItem(this)">✕ Remove</button>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>HS Code <span class="required">*</span></label>
                    <input type="text" name="items[${newIndex}][hsCode]" placeholder="e.g., 0101.2100" required>
                </div>
                
                <div class="form-group">
                    <label>Product Description <span class="required">*</span></label>
                    <input type="text" name="items[${newIndex}][productDescription]" placeholder="Product/service description" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Sale Type <span class="required">*</span></label>
                    <select name="items[${newIndex}][saleType]" required>
                        <option value="">-- Select Sale Type --</option>
                        ${getSaleTypeOptions()}
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Tax Rate <span class="required">*</span></label>
                    <select name="items[${newIndex}][rate]" class="rate-field" required>
                        <option value="">-- Select Rate --</option>
                        ${getTaxRateOptions()}
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Unit of Measure <span class="required">*</span></label>
                    <select name="items[${newIndex}][uoM]" required>
                        <option value="">-- Select UOM --</option>
                        ${getUOMOptions()}
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Quantity <span class="required">*</span></label>
                    <input type="number" name="items[${newIndex}][quantity]" step="0.0001" min="0" placeholder="0.0000" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Value Excl. ST <span class="required">*</span></label>
                    <input type="number" name="items[${newIndex}][valueSalesExcludingST]" class="value-excl-st" step="0.01" min="0" placeholder="0.00" required>
                </div>
                
                <div class="form-group">
                    <label>Sales Tax Applicable <span class="required">*</span></label>
                    <input type="number" name="items[${newIndex}][salesTaxApplicable]" class="sales-tax" step="0.01" min="0" placeholder="0.00" required>
                </div>
                
                <div class="form-group">
                    <label>Total Value <span class="required">*</span></label>
                    <input type="number" name="items[${newIndex}][totalValues]" class="total-value" step="0.01" min="0" placeholder="0.00" required>
                </div>
            </div>
            
            <details class="optional-fields">
                <summary>📋 Optional Tax Fields</summary>
                <div class="form-row">
                    <div class="form-group">
                        <label>Fixed/Notified Value</label>
                        <input type="number" name="items[${newIndex}][fixedNotifiedValueOrRetailPrice]" step="0.01" min="0" placeholder="0.00">
                    </div>
                    
                    <div class="form-group">
                        <label>ST Withheld at Source</label>
                        <input type="number" name="items[${newIndex}][salesTaxWithheldAtSource]" step="0.01" min="0" placeholder="0.00">
                    </div>
                    
                    <div class="form-group">
                        <label>Extra Tax</label>
                        <input type="number" name="items[${newIndex}][extraTax]" step="0.01" min="0" placeholder="0.00">
                    </div>
                    
                    <div class="form-group">
                        <label>Further Tax</label>
                        <input type="number" name="items[${newIndex}][furtherTax]" step="0.01" min="0" placeholder="0.00">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>FED Payable</label>
                        <input type="number" name="items[${newIndex}][fedPayable]" step="0.01" min="0" placeholder="0.00">
                    </div>
                    
                    <div class="form-group">
                        <label>Discount</label>
                        <input type="number" name="items[${newIndex}][discount]" step="0.01" min="0" placeholder="0.00">
                    </div>
                    
                    <div class="form-group">
                        <label>SRO Schedule No</label>
                        <input type="text" name="items[${newIndex}][sroScheduleNo]" placeholder="Optional">
                    </div>
                    
                    <div class="form-group">
                        <label>SRO Item Serial No</label>
                        <input type="text" name="items[${newIndex}][sroItemSerialNo]" placeholder="Optional">
                    </div>
                </div>
            </details>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', itemHTML);
    attachItemCalculators();
    updateItemNumbers();
}

function removeItem(button) {
    const itemCard = button.closest('.item-card');
    if (itemCard) {
        const itemCards = document.querySelectorAll('.item-card');
        if (itemCards.length <= 1) {
            alert('You must have at least one invoice item.');
            return;
        }

        itemCard.remove();
        itemCount--;
        updateItemNumbers();
    }
}

function updateItemNumbers() {
    const itemCards = document.querySelectorAll('.item-card');
    itemCards.forEach((card, index) => {
        const numberSpan = card.querySelector('.item-number');
        if (numberSpan) {
            numberSpan.textContent = index + 1;
        }
    });
}

function attachItemCalculators() {
    const itemCards = document.querySelectorAll('.item-card');
    
    itemCards.forEach(card => {
        const rateField = card.querySelector('.rate-field');
        const valueField = card.querySelector('.value-excl-st');
        const taxField = card.querySelector('.sales-tax');
        const totalField = card.querySelector('.total-value');

        if (rateField && valueField && taxField && totalField) {
            rateField.addEventListener('change', () => calculateSalesTax(card));
            valueField.addEventListener('input', () => calculateSalesTax(card));
            valueField.addEventListener('input', () => calculateTotal(card));
            taxField.addEventListener('input', () => calculateTotal(card));
        }
    });
}

function calculateSalesTax(itemCard) {
    const rateField = itemCard.querySelector('.rate-field');
    const valueField = itemCard.querySelector('.value-excl-st');
    const taxField = itemCard.querySelector('.sales-tax');

    if (!rateField || !valueField || !taxField) return;

    const rateValue = parseFloat(rateField.value.replace('%', '')) || 0;
    const valueExcl = parseFloat(valueField.value) || 0;

    const salesTax = (valueExcl * rateValue) / 100;
    taxField.value = salesTax.toFixed(2);

    calculateTotal(itemCard);
}

function calculateTotal(itemCard) {
    const valueField = itemCard.querySelector('.value-excl-st');
    const taxField = itemCard.querySelector('.sales-tax');
    const totalField = itemCard.querySelector('.total-value');

    if (!valueField || !taxField || !totalField) return;

    const valueExcl = parseFloat(valueField.value) || 0;
    const salesTax = parseFloat(taxField.value) || 0;

    const total = valueExcl + salesTax;
    totalField.value = total.toFixed(2);
}

function getSaleTypeOptions() {
    const types = [
        'Goods at Standard Rate (default)',
        'Goods at Reduced Rate',
        'Goods at zero-rate',
        'Exempt Goods',
        '3rd Schedule Goods',
        'Goods (FED in ST Mode)',
        'Services',
        'Telecommunication services'
    ];

    return types.map(type => `<option value="${type}">${type}</option>`).join('');
}

function getTaxRateOptions() {
    const rates = ['0%', '1%', '2%', '5%', '10%', '12%', '15%', '17%', '18%'];
    return rates.map(rate => `<option value="${rate}">${rate}</option>`).join('');
}

function getUOMOptions() {
    const firstSelect = document.querySelector('select[name*="[uoM]"]');
    if (!firstSelect) return '';

    const options = Array.from(firstSelect.options);
    return options.map(opt => {
        if (opt.value === '') return '<option value="">-- Select UOM --</option>';
        return `<option value="${opt.value}">${opt.textContent}</option>`;
    }).join('');
}
