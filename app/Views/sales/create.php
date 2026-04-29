<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div style="max-width: 1000px; margin: 0 auto;">
    <div class="glass-panel card" style="padding: 1.5rem;">
        <h3 style="margin-bottom: 1rem;">New Sale / GST Billing</h3>
        
        <form action="<?= base_url('sales/store') ?>" method="post" id="billing-form">
            <?= csrf_field() ?>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <!-- Customer Info -->
                <div class="glass-panel" style="padding: 1rem; background: rgba(255,255,255,0.02);">
                    <h4 style="margin-bottom: 0.8rem; color: var(--primary);">Customer Details</h4>
                    <div style="margin-bottom: 1rem;">
                        <div style="display: flex; gap: 0.5rem; position: relative;">
                            <input type="text" id="phone-search" class="form-control" placeholder="e.g. 9884011223" style="flex: 1;" autocomplete="off" maxlength="10">
                            <button type="button" id="btn-search-customer" class="btn btn-sm" style="background: var(--primary); color: white; padding: 0 1rem;"><i class="fas fa-search"></i></button>
                            
                            <!-- Dynamic Suggestions List -->
                            <div id="phone-suggestions" style="display: none; position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); z-index: 1000; margin-top: 5px; max-height: 200px; overflow-y: auto;"></div>
                        </div>
                    </div>
                    
                    <div id="customer-display" style="display: none; padding: 1rem; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0; margin-top: 1rem;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <div>
                                <h5 id="disp-name" style="margin: 0; font-weight: 800; color: var(--text-main);"></h5>
                                <p id="disp-phone" style="margin: 3px 0; font-size: 0.8rem; color: var(--text-muted);"></p>
                                <span id="disp-state" class="badge" style="background: #e0f2fe; color: #0369a1; font-size: 0.7rem;"></span>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline" onclick="clearCustomer()" style="font-size: 0.7rem; padding: 4px 8px;">Change</button>
                        </div>
                        <input type="hidden" name="lead_id" id="lead_id_input" required>
                    </div>

                    <div id="customer-not-found" style="display: none; margin-top: 1rem; padding: 1.5rem; background: #fff1f2; border: 1px solid #fecaca; border-radius: 16px; text-align: center; animation: fadeIn 0.3s ease;">
                        <p style="font-size: 0.85rem; color: #991b1b; margin-bottom: 1rem; font-weight: 600;">Customer not found in records!</p>
                        <button type="button" onclick="openQuickLeadModal()" class="btn" style="background: #e11d48; color: white; border: none; display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 12px; font-weight: 700; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(225, 29, 72, 0.2); cursor: pointer;">
                            <i class="fas fa-user-plus"></i> Register New Customer
                        </button>
                    </div>

                    <div id="search-placeholder" style="font-size: 0.85rem; color: var(--text-muted); margin-top: 1rem; text-align: center; border: 1px dashed #cbd5e1; padding: 1.5rem; border-radius: 12px;">
                        <i class="fas fa-user-plus" style="font-size: 1.5rem; display: block; margin-bottom: 0.5rem; opacity: 0.3;"></i>
                        Enter customer phone to start billing.
                    </div>
                </div>

                <!-- Payment Info -->
                <div class="glass-panel" style="padding: 1rem; background: rgba(255,255,255,0.02);">
                    <h4 style="margin-bottom: 0.8rem; color: var(--secondary);">Payment Details</h4>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.4rem;"><i class="fas fa-wallet" style="margin-right: 5px; color: var(--primary);"></i> Payment Mode</label>
                        <select name="payment_type" class="form-control" id="payment-mode">
                            <option value="cash">Cash / UPI (Immediate)</option>
                            <option value="credit">Credit (Udhaar)</option>
                        </select>
                    </div>
                    <div id="credit-fields" style="display: none; margin-top: 1rem;">
                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.4rem;"><i class="fas fa-hand-holding-usd" style="margin-right: 5px; color: var(--primary);"></i> Down Payment</label>
                            <input type="number" name="paid_amount" class="form-control" placeholder="0.00">
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.4rem;"><i class="fas fa-calendar-alt" style="margin-right: 5px; color: var(--primary);"></i> Due Date</label>
                            <input type="date" name="due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" min="<?= date('Y-m-d') ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Selection -->
            <div class="glass-panel" style="padding: 1rem; margin-bottom: 1rem;">
                <h4 style="margin-bottom: 1rem;">Products & Items</h4>
                <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 1fr; gap: 0.75rem; align-items: flex-end; margin-bottom: 0.75rem;">
                    <div>
                        <label style="display: block; font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.4rem;"><i class="fas fa-search" style="margin-right: 5px; color: var(--primary);"></i> Search Item</label>
                            <select id="product-selector" class="form-control" style="width: 100%;">
                                <option value="">-- Select Item to Add --</option>
                                <optgroup label="Finished Products">
                                    <?php foreach($products as $p): ?>
                                        <option value="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>" data-name="<?= $p['name'] ?>" data-stock="<?= $p['stock'] ?>" data-type="product">
                                            <?= $p['name'] ?> (₹<?= number_format($p['price'], 2) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                                <optgroup label="Raw Materials / Components">
                                    <?php foreach($raw_materials as $rm): ?>
                                        <option value="<?= $rm['id'] ?>" data-price="0" data-name="<?= $rm['name'] ?>" data-stock="<?= $rm['stock'] ?>" data-type="material">
                                            <?= $rm['name'] ?> (Stock: <?= $rm['stock'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            </select>
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.4rem;"><i class="fas fa-tag" style="margin-right: 5px; color: var(--primary);"></i> Price</label>
                        <input type="number" id="price-picker" class="form-control" placeholder="0.00" step="0.01">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.4rem;"><i class="fas fa-sort-numeric-up" style="margin-right: 5px; color: var(--primary);"></i> Qty</label>
                        <input type="number" id="qty-picker" class="form-control" value="1" min="1">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.4rem;"><i class="fas fa-percentage" style="margin-right: 5px; color: var(--primary);"></i> GST %</label>
                        <select id="tax-picker" class="form-control">
                            <option value="18">18% (Std)</option>
                            <option value="12">12%</option>
                            <option value="5">5%</option>
                            <option value="28">28% (Lux)</option>
                        </select>
                    </div>
                    <div>
                        <button type="button" class="btn btn-primary" id="add-item" style="width: 100%;">Add Item</button>
                    </div>
                </div>

                <div style="margin-top: 1rem;">
                    <table id="cart-table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>GST Amt</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Items will be added here via JS -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Totals -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="glass-panel" style="padding: 1rem;">
                    <h4 style="margin-bottom: 0.5rem;">Tax Summary</h4>
                    <div id="tax-breakdown" style="font-size: 0.9rem;">
                        <p>CGST: ₹<span id="label-cgst">0.00</span></p>
                        <p>SGST: ₹<span id="label-sgst">0.00</span></p>
                        <p>IGST: ₹<span id="label-igst">0.00</span></p>
                        <hr style="margin: 0.5rem 0; border: none; border-top: 1px solid var(--border-color);">
                        <p style="font-weight: 600;">Total Tax: ₹<span id="label-total-tax">0.00</span></p>
                    </div>
                    
                    <!-- Hidden inputs for form submission -->
                    <input type="hidden" name="cart_items" id="input-cart-items" value="[]">
                    <input type="hidden" name="total_cgst" id="input-cgst" value="0">
                    <input type="hidden" name="total_sgst" id="input-sgst" value="0">
                    <input type="hidden" name="total_igst" id="input-igst" value="0">
                    <input type="hidden" name="total_tax" id="input-total-tax" value="0">
                    <input type="hidden" name="grand_total" id="input-grand-total" value="0">
                </div>
                <div class="glass-panel" style="padding: 1rem; display: flex; flex-direction: column; justify-content: center; align-items: center; background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(168, 85, 247, 0.1));">
                    <h2 style="font-size: 2rem; margin-bottom: 0.2rem;">₹<span id="label-grand-total">0.00</span></h2>
                    <p style="color: var(--text-muted); margin-bottom: 0.8rem; font-size: 0.85rem;">Grand Total (Incl. Taxes)</p>
                    <button type="submit" id="btn-submit-invoice" class="btn btn-primary" style="width: 100%; font-size: 1.1rem; padding: 0.8rem; cursor: not-allowed; opacity: 0.6;" disabled>
                        <i class="fas fa-file-invoice"></i> Generate Invoice
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Quick Register Modal -->
<div id="quickLeadModal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(8px);">
    <div style="background: white; max-width: 500px; margin: 5% auto; padding: 2rem; border-radius: 20px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); animation: slideDown 0.3s ease-out;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="margin: 0; font-weight: 800; color: #1e293b;">Quick Registration</h3>
            <button type="button" onclick="closeQuickLeadModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #64748b;">&times;</button>
        </div>
        
        <form id="quick-lead-form">
            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.85rem; color: #64748b; margin-bottom: 0.4rem;">Customer Name *</label>
                <input type="text" name="customer_name" class="form-control" placeholder="e.g. Rahul Sharma" required maxlength="20" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '');">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.85rem; color: #64748b; margin-bottom: 0.4rem;">Phone Number *</label>
                <input type="text" name="phone" id="quick-phone" class="form-control" placeholder="10 Digit Number" required maxlength="10" oninput="this.value = this.value.replace(/\D/g, '').substring(0, 10);">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.85rem; color: #64748b; margin-bottom: 0.4rem;">State</label>
                <input type="text" name="state" class="form-control" placeholder="e.g. Maharashtra" value="Local">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.85rem; color: #64748b; margin-bottom: 0.4rem;">Address</label>
                <textarea name="address" class="form-control" style="height: 60px; resize: none;" placeholder="Full address details..."></textarea>
            </div>

            <div style="margin-bottom: 1.5rem; padding: 1rem; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px;">
                <p style="font-size: 0.75rem; font-weight: 700; color: var(--primary); margin-bottom: 0.8rem; text-transform: uppercase;">Initial Follow-up Task</p>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                    <div>
                        <label style="display: block; font-size: 0.7rem; color: #64748b; margin-bottom: 0.3rem;">Scheduled Date</label>
                        <input type="date" name="follow_up_date" class="form-control" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" min="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.7rem; color: #64748b; margin-bottom: 0.3rem;">Short Note</label>
                        <input type="text" name="follow_up_notes" class="form-control" placeholder="e.g. Call to demo" value="Quick registration during billing">
                    </div>
                </div>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="button" onclick="closeQuickLeadModal()" class="btn" style="flex: 1; background: #f1f5f9; color: #64748b;">Cancel</button>
                <button type="submit" class="btn btn-primary" style="flex: 2;">Save & Select Customer</button>
            </div>
        </form>
    </div>
</div>

<style>
@keyframes slideDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const leads = <?= json_encode($leads) ?>;
    let selectedLead = null;
    const shopState = "<?= $shop['state'] ?? 'Local' ?>";
    let cart = [];

    $('#payment-mode').change(function() {
        if($(this).val() === 'credit') {
            $('#credit-fields').slideDown();
        } else {
            $('#credit-fields').slideUp();
        }
    });

    $('#phone-search').on('input', function() {
        let val = $(this).val().replace(/\D/g, '');
        if (val.length > 10) val = val.substring(0, 10);
        $(this).val(val);

        const query = val;
        const suggestionsBox = $('#phone-suggestions');
        
        if (!query || query.length < 2) {
            suggestionsBox.hide().empty();
            return;
        }

        const matches = leads.filter(l => l.phone.includes(query) || l.customer_name.toLowerCase().includes(query));

        if (matches.length > 0) {
            suggestionsBox.empty().show();
            matches.forEach(m => {
                const item = $(`
                    <div style="padding: 10px 15px; cursor: pointer; border-bottom: 1px solid #f1f5f9; hover: background: #f8fafc;">
                        <span style="font-weight: 700; display: block; font-size: 0.9rem;">${m.customer_name}</span>
                        <span style="font-size: 0.75rem; color: var(--text-muted);">${m.phone}</span>
                    </div>
                `);
                item.on('click', function() {
                    $('#phone-search').val(m.phone);
                    suggestionsBox.hide().empty();
                    selectCustomer(m);
                });
                suggestionsBox.append(item);
            });
        } else {
            suggestionsBox.hide().empty();
        }
    });

    // Close suggestions on click outside
    $(document).on('click', function(e) { if (!$(e.target).closest('#phone-search, #phone-suggestions').length) $('#phone-suggestions').hide(); });

    $('#btn-search-customer').click(function() {
        const phone = $('#phone-search').val().trim();
        if(!phone) return;
        const lead = leads.find(l => l.phone.includes(phone));
        if(lead) selectCustomer(lead);
        else showNotFound(phone);
    });

    function selectCustomer(lead) {
        selectedLead = lead;
        $('#search-placeholder').hide();
        $('#customer-not-found').hide();
        $('#customer-display').show();
        $('#disp-name').text(selectedLead.customer_name);
        $('#disp-phone').text(selectedLead.phone);
        $('#disp-state').text(selectedLead.state);
        $('#lead_id_input').val(selectedLead.id);
        $('#phone-suggestions').hide();
        calculateTotals();
    }

    function showNotFound(phone) {
        $('#search-placeholder').hide();
        $('#customer-display').hide();
        $('#customer-not-found').show();
        // Set the phone in the search field but also keep it ready for quick registration
    }

    window.openQuickLeadModal = function() {
        const phone = $('#phone-search').val();
        $('#quick-phone').val(phone);
        $('#quickLeadModal').show();
    }

    window.closeQuickLeadModal = function() {
        $('#quickLeadModal').hide();
        $('#quick-lead-form')[0].reset();
    }

    $('#quick-lead-form').on('submit', function(e) {
        e.preventDefault();
        const btn = $(this).find('button[type="submit"]');
        const originalText = btn.text();
        
        btn.prop('disabled', true).text('Saving...');
        
        $.ajax({
            url: '<?= base_url('leads/quick-store') ?>',
            method: 'POST',
            data: $(this).serialize() + '&<?= csrf_token() ?>=<?= csrf_hash() ?>',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    // 1. Update the local leads array
                    leads.push(response.lead);
                    // 2. Select this customer
                    selectCustomer(response.lead);
                    // 3. Clear and close
                    closeQuickLeadModal();
                    Swal.fire({ icon: 'success', title: 'Customer Registered', timer: 1500, showConfirmButton: false });
                } else {
                    Swal.fire({ icon: 'error', title: 'Failed', text: response.message || 'Validation error' });
                }
            },
            error: function() {
                Swal.fire({ icon: 'error', title: 'System Error', text: 'Could not connect to server' });
            },
            complete: function() {
                btn.prop('disabled', false).text(originalText);
            }
        });
    });

    $('#phone-search').keypress(function(e) { if(e.which == 13) { e.preventDefault(); $('#btn-search-customer').click(); } });

    window.clearCustomer = function() {
        selectedLead = null;
        $('#lead_id_input').val('');
        $('#customer-display').hide();
        $('#customer-not-found').hide();
        $('#search-placeholder').show();
        $('#phone-search').val('').removeClass('is-valid').addClass('is-invalid').focus();
        validateForm();
    }

    // --- FORM VALIDATION LOGIC ---
    function validateForm() {
        let isValid = true;

        // 1. Customer Check
        if (!selectedLead) {
            $('#phone-search').addClass('is-invalid');
            isValid = false;
        } else {
            $('#phone-search').removeClass('is-invalid').addClass('is-valid');
        }

        // 2. Cart Check
        if (cart.length === 0) {
            isValid = false;
        }

        // 3. Credit Check
        if ($('#payment-mode').val() === 'credit') {
            const dueDate = $('input[name="due_date"]').val();
            if (!dueDate) {
                $('input[name="due_date"]').addClass('is-invalid');
                isValid = false;
            } else {
                $('input[name="due_date"]').removeClass('is-invalid');
            }
        }

        // Toggle Button
        const btn = $('#btn-submit-invoice');
        if (isValid) {
            btn.prop('disabled', false).css({ 'cursor': 'pointer', 'opacity': '1' });
        } else {
            btn.prop('disabled', true).css({ 'cursor': 'not-allowed', 'opacity': '0.6' });
        }
    }

    // Blur events for real-time feedback
    $('#phone-search').on('blur', function() {
        if (!selectedLead) $(this).addClass('is-invalid');
        validateForm();
    });

    $('input[name="due_date"]').on('blur change', function() {
        validateForm();
    });

    $('#payment-mode').on('change', function() {
        validateForm();
    });

    $('#product-selector').change(function() {
        const price = $(this).find(':selected').data('price');
        $('#price-picker').val(price);
    });

    $('#add-item').click(function() {
        const prodId = $('#product-selector').val();
        const selectedOption = $('#product-selector option:selected');
        const prodName = selectedOption.data('name');
        const price = parseFloat($('#price-picker').val() || 0);
        const qty = parseInt($('#qty-picker').val());
        const taxRate = parseFloat($('#tax-picker').val());
        const itemType = selectedOption.data('type');

        if(!prodId) return Swal.fire({ icon: 'warning', title: 'Select an item!' });
        if(price < 0) return Swal.fire({ icon: 'warning', title: 'Price cannot be negative!' });

        const item = {
            id: prodId,
            name: prodName,
            price: price,
            qty: qty,
            taxRate: taxRate,
            taxAmt: (price * qty * taxRate) / 100,
            total: (price * qty) + ((price * qty * taxRate) / 100),
            type: itemType
        };

        cart.push(item);
        renderCart();
        calculateTotals();
        validateForm();
        
        // Reset selections
        $('#product-selector').val('').trigger('change');
        $('#qty-picker').val(1);
    });

    function renderCart() {
        const tbody = $('#cart-table tbody');
        tbody.empty();
        cart.forEach((item, index) => {
            tbody.append(`
                <tr>
                    <td>${item.name}</td>
                    <td>${item.qty}</td>
                    <td>₹${item.price.toFixed(2)}</td>
                    <td>₹${item.taxAmt.toFixed(2)}</td>
                    <td>₹${item.total.toFixed(2)}</td>
                    <td><button type="button" class="btn btn-sm btn-danger" onclick="removeItem(${index})"><i class="fas fa-times"></i></button></td>
                </tr>
            `);
        });
    }

    window.removeItem = function(index) {
        cart.splice(index, 1);
        renderCart();
        calculateTotals();
        validateForm();
    }

    function calculateTotals() {
        const customerState = selectedLead ? selectedLead.state : 'Local';
        const isInterState = customerState.toLowerCase() !== shopState.toLowerCase();

        let totalTax = 0;
        let grandTotal = 0;

        cart.forEach(item => {
            totalTax += item.taxAmt;
            grandTotal += item.total;
        });

        let cgst = 0, sgst = 0, igst = 0;

        if(isInterState) {
            igst = totalTax;
        } else {
            cgst = totalTax / 2;
            sgst = totalTax / 2;
        }

        $('#label-cgst').text(cgst.toFixed(2));
        $('#label-sgst').text(sgst.toFixed(2));
        $('#label-igst').text(igst.toFixed(2));
        $('#label-total-tax').text(totalTax.toFixed(2));
        $('#label-grand-total').text(grandTotal.toFixed(2));

        $('#input-cart-items').val(JSON.stringify(cart));
        $('#input-cgst').val(cgst);
        $('#input-sgst').val(sgst);
        $('#input-igst').val(igst);
        $('#input-total-tax').val(totalTax);
        $('#input-grand-total').val(grandTotal);

        // Update max for down payment
        const paidAmountInput = $('input[name="paid_amount"]');
        paidAmountInput.attr('max', grandTotal);
        if (parseFloat(paidAmountInput.val()) > grandTotal) {
            paidAmountInput.val(grandTotal);
        }
    }

    $('input[name="paid_amount"]').on('input', function() {
        const grandTotal = parseFloat($('#input-grand-total').val() || 0);
        let val = parseFloat($(this).val() || 0);
        if (val > grandTotal) {
            $(this).val(grandTotal);
        }
    });

    // --- FRONTEND BUG FIX: Prevent empty submission ---
    $('#billing-form').on('submit', function(e) {
        if(cart.length === 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Cart is empty',
                text: 'Please add items to the cart before generating an invoice.'
            });
            return false;
        }
        if(!$('#lead_id_input').val()) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Customer Required',
                text: 'Please select a customer to proceed with billing.'
            });
            return false;
        }
    });
</script>
<?= $this->endSection() ?>
