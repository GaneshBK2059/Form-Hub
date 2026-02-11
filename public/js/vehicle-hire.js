// Vehicle Hire Form JavaScript
class VehicleHireForm {
    constructor() {
        this.itemIndex = 1;
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.calculateAll();
        this.updateDeleteButtons();
    }

    setupEventListeners() {
        // Add item button
        $('#addItemBtn').click(() => this.addItemRow());
        
        // Delete item button (event delegation)
        $(document).on('click', '.delete-row', (e) => this.deleteItemRow(e));
        
        // Form inputs that trigger calculations
        $(document).on('input', '.rate, .qty, .addition, .deduction', () => this.calculateAll());
        $(document).on('change', 'input[name="vat_applicable"]', () => this.calculateAll());
        
        // Other taxes toggle
        $('input[name="other_taxes"]').change((e) => {
            $('#otherTaxesDetails').toggle(e.target.value === 'yes');
        });
        
        // Form validation
        $('#vehicleHireForm').submit((e) => this.validateForm(e));
        
        // Reset form
        $('#resetFormBtn').click(() => this.resetForm());
    }

    addItemRow() {
        const tbody = $('#itemsTbody');
        const newRow = this.createItemRow(this.itemIndex);
        
        tbody.append(newRow);
        this.itemIndex++;
        this.updateDeleteButtons();
        
        // Focus on the new row's description field
        tbody.find('tr:last-child input[name^="items"]').first().focus();
    }

    createItemRow(index) {
        return `
            <tr class="item-row">
                <td class="text-center align-middle">${index + 1}</td>
                <td>
                    <input type="text" name="items[${index}][description]" 
                           class="form-control form-control-sm" 
                           placeholder="Enter description" required>
                </td>
                <td>
                    <input type="text" name="items[${index}][from_location]" 
                           class="form-control form-control-sm" 
                           placeholder="From location" required>
                </td>
                <td>
                    <input type="text" name="items[${index}][to_location]" 
                           class="form-control form-control-sm" 
                           placeholder="To location" required>
                </td>
                <td>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text">NRs</span>
                        </div>
                        <input type="number" step="0.01" name="items[${index}][rate_per_tips]" 
                               class="form-control form-control-sm rate text-right" 
                               placeholder="0.00" required>
                    </div>
                </td>
                <td>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text">NRs</span>
                        </div>
                        <input type="number" step="0.01" name="items[${index}][night_stay]" 
                               class="form-control form-control-sm night-stay text-right" 
                               placeholder="0.00">
                    </div>
                </td>
                <td>
                    <input type="number" name="items[${index}][quantity]" 
                           class="form-control form-control-sm qty text-right" 
                           value="1" min="1" required>
                </td>
                <td>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text">NRs</span>
                        </div>
                        <input type="text" name="items[${index}][total]" 
                               class="form-control form-control-sm row-total text-right" 
                               placeholder="0.00" readonly>
                    </div>
                </td>
                <td class="text-center align-middle">
                    <button type="button" class="btn btn-delete">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    }

    deleteItemRow(event) {
        const rows = $('.item-row');
        
        if (rows.length <= 1) {
            this.showToast('At least one item is required', 'warning');
            return;
        }
        
        if (confirm('Are you sure you want to delete this item?')) {
            $(event.target).closest('tr').remove();
            this.reindexRows();
            this.updateDeleteButtons();
            this.calculateAll();
            this.showToast('Item deleted successfully', 'success');
        }
    }

    reindexRows() {
        $('.item-row').each((index, row) => {
            $(row).find('td:first-child').text(index + 1);
            
            $(row).find('input').each((_, input) => {
                const name = $(input).attr('name');
                if (name && name.includes('items[')) {
                    const newName = name.replace(/items\[\d+\]/, `items[${index}]`);
                    $(input).attr('name', newName);
                }
            });
        });
    }

    updateDeleteButtons() {
        const rows = $('.item-row');
        const deleteButtons = $('.delete-row');
        
        deleteButtons.prop('disabled', rows.length <= 1);
        
        if (rows.length <= 1) {
            deleteButtons.addClass('btn-secondary').removeClass('btn-danger');
        } else {
            deleteButtons.addClass('btn-danger').removeClass('btn-secondary');
        }
    }

    calculateRowTotal(row) {
        const rate = parseFloat($(row).find('.rate').val()) || 0;
        const qty = parseInt($(row).find('.qty').val()) || 1;
        const rowTotal = rate * qty;
        
        $(row).find('.row-total').val(rowTotal.toFixed(2));
        return rowTotal;
    }

    calculateAll() {
        let subtotal = 0;
        
        // Calculate each row and subtotal
        $('.item-row').each((_, row) => {
            subtotal += this.calculateRowTotal(row);
        });
        
        // Update subtotal display
        $('#subtotal').val(subtotal.toFixed(2));
        $('#display_subtotal').text(subtotal.toFixed(2));
        
        // Calculate VAT
        const vatApplicable = $('input[name="vat_applicable"]:checked').val() === 'yes';
        const vatAmount = vatApplicable ? subtotal * 0.13 : 0;
        $('#display_vat').text(vatAmount.toFixed(2));
        
        // Calculate additions
        let additions = vatAmount;
        $('.addition').each((_, input) => {
            additions += parseFloat($(input).val()) || 0;
        });
        $('#display_additions').text(additions.toFixed(2));
        
        // Calculate deductions
        let deductions = 0;
        $('.deduction').each((_, input) => {
            deductions += parseFloat($(input).val()) || 0;
        });
        $('#display_deductions').text(deductions.toFixed(2));
        
        // Calculate grand total
        const grandTotal = subtotal + additions - deductions;
        $('#display_grand_total').text(grandTotal.toFixed(2));
    }

    validateForm(event) {
        let isValid = true;
        let firstErrorField = null;
        
        // Check if at least one item has description
        $('input[name^="items"][name$="[description]"]').each((index, input) => {
            if (!$(input).val().trim()) {
                isValid = false;
                if (!firstErrorField) firstErrorField = input;
                $(input).addClass('is-invalid');
            } else {
                $(input).removeClass('is-invalid');
            }
        });
        
        // Check date field
        const dateField = $('input[name="date"]');
        if (!dateField.val()) {
            isValid = false;
            if (!firstErrorField) firstErrorField = dateField[0];
            dateField.addClass('is-invalid');
        } else {
            dateField.removeClass('is-invalid');
        }
        
        if (!isValid) {
            event.preventDefault();
            this.showToast('Please fill in all required fields', 'error');
            if (firstErrorField) firstErrorField.focus();
            return false;
        }
        
        // Show loading state
        this.showLoading(true);
        return true;
    }

    resetForm() {
        if (confirm('Are you sure you want to reset the form? All entered data will be lost.')) {
            // Reset to initial state
            const tbody = $('#itemsTbody');
            const rows = $('.item-row');
            
            // Remove all but first row
            rows.slice(1).remove();
            
            // Clear first row inputs
            const firstRow = tbody.find('tr:first-child');
            firstRow.find('input').each((_, input) => {
                if (!$(input).prop('readonly')) {
                    $(input).val('');
                }
            });
            
            // Set quantity to 1
            firstRow.find('.qty').val(1);
            
            // Reset other form fields
            $('input[type="radio"]').prop('checked', function() {
                return $(this).val() === 'yes' || $(this).val() === 'no';
            });
            
            $('.addition, .deduction').val(0);
            $('#otherTaxesDetails').hide();
            $('#districts_to_cover, #other_taxes_details, textarea[name="terms_notes"]').val('');
            
            // Reset counters and calculations
            this.itemIndex = 1;
            this.updateDeleteButtons();
            this.calculateAll();
            
            this.showToast('Form has been reset', 'success');
        }
    }

    showLoading(show) {
        if (show) {
            $('<div class="loading-overlay"><div class="spinner-border text-primary"></div></div>')
                .appendTo('#vehicleHireForm');
        } else {
            $('.loading-overlay').remove();
        }
    }

    showToast(message, type = 'info') {
        // Remove existing toasts
        $('.toast').remove();
        
        const toast = $(`
            <div class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-delay="3000">
                <div class="toast-header">
                    <strong class="mr-auto">Vehicle Hire</strong>
                    <button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="toast-body">
                    <i class="fas fa-${this.getToastIcon(type)} mr-2"></i>
                    ${message}
                </div>
            </div>
        `);
        
        // Add appropriate class based on type
        toast.addClass(`border-${type}`);
        
        $('body').append(toast);
        toast.toast('show');
        
        // Remove after hide
        toast.on('hidden.bs.toast', () => toast.remove());
    }

    getToastIcon(type) {
        const icons = {
            'success': 'check-circle',
            'error': 'exclamation-circle',
            'warning': 'exclamation-triangle',
            'info': 'info-circle'
        };
        return icons[type] || 'info-circle';
    }
}

// Initialize when document is ready
$(document).ready(() => {
    window.vehicleHireForm = new VehicleHireForm();
});