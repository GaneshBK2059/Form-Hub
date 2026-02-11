@extends('adminlte::page')

@section('title', isset($printingEstimate) ? 'Edit Printing Estimate' : 'Create Printing Estimate')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card {{ isset($printingEstimate) ? 'card-warning' : 'card-primary' }}">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas {{ isset($printingEstimate) ? 'fa-edit' : 'fa-print' }} mr-2"></i>
                            <strong>{{ isset($printingEstimate) ? 'Edit' : 'Create' }} Chhapakhana Estimate
                                (Quotation)</strong>
                        </h3>
                    </div>

                    <form
                        action="{{ isset($printingEstimate) ? route('printing-estimates.update', $printingEstimate) : route('printing-estimates.store') }}"
                        method="POST" id="printingEstimateForm">
                        @csrf
                        @if (isset($printingEstimate))
                            @method('PUT')
                        @endif

                        <div class="card-body">
                            <!-- Header Information -->
                            <div class="text-center mb-4">
                                <h4
                                    class="font-weight-bold {{ isset($printingEstimate) ? 'text-warning' : 'text-primary' }} mb-2">
                                    {{ isset($printingEstimate) ? 'Edit Printing Estimate' : 'Chhapakhana Estimate' }}
                                </h4>
                                <h6 class="text-muted">
                                    {{ isset($printingEstimate) ? 'Estimate #' . $printingEstimate->id : 'Printing & Publishing Quotation' }}
                                </h6>
                            </div>

                            <!-- Basic Information -->
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="date">Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="date" name="date"
                                            value="{{ old('date', isset($printingEstimate) ? $printingEstimate->date->format('Y-m-d') : date('Y-m-d')) }}"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="warehouse">Warehouse</label>
                                        <select class="form-control" id="warehouse" name="warehouse">
                                            <option value="">Select Option</option>
                                            <option value="Main Warehouse"
                                                {{ old('warehouse', isset($printingEstimate) ? $printingEstimate->warehouse : '') == 'Main Warehouse' ? 'selected' : '' }}>
                                                Main Warehouse</option>
                                            <option value="Branch Warehouse"
                                                {{ old('warehouse', isset($printingEstimate) ? $printingEstimate->warehouse : '') == 'Branch Warehouse' ? 'selected' : '' }}>
                                                Branch Warehouse</option>
                                            <option value="Central Store"
                                                {{ old('warehouse', isset($printingEstimate) ? $printingEstimate->warehouse : '') == 'Central Store' ? 'selected' : '' }}>
                                                Central Store</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="name_works">Name Works <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="name_works" name="name_works"
                                            value="{{ old('name_works', isset($printingEstimate) ? $printingEstimate->name_works : '') }}"
                                            placeholder="Enter work/project name" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Items Table -->
                            <div class="card card-outline card-info mb-4">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">
                                        <i class="fas fa-list-alt mr-2"></i> Printing Items
                                    </h4>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-sm btn-success" id="addItemBtn">
                                            <i class="fas fa-plus mr-1"></i> Add Item
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover mb-0" id="itemsTable">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th class="text-center">#</th>
                                                    <th>Descriptions <span class="text-danger">*</span></th>
                                                    <th>Unit <span class="text-danger">*</span></th>
                                                    <th class="text-center">Qty <span class="text-danger">*</span></th>
                                                    <th class="text-right">Rate in Rs <span class="text-danger">*</span>
                                                    </th>
                                                    <th class="text-right">Rate in Amount</th>
                                                    <th class="text-right">Total Amount</th>
                                                    <th>Remarks</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="itemsTbody">
                                                @php
                                                    $items = old(
                                                        'items',
                                                        isset($printingEstimate)
                                                            ? $printingEstimate->items->toArray()
                                                            : [],
                                                    );
                                                    $itemCount = count($items);
                                                @endphp

                                                @if ($itemCount > 0)
                                                    @foreach ($items as $index => $item)
                                                        <tr class="item-row" data-index="{{ $index }}">
                                                            <td class="text-center align-middle">{{ $index + 1 }}</td>
                                                            <td>
                                                                <textarea name="items[{{ $index }}][description]" class="form-control form-control-sm" rows="2" required>{{ $item['description'] ?? '' }}</textarea>
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    name="items[{{ $index }}][unit]"
                                                                    class="form-control form-control-sm" required
                                                                    value="{{ $item['unit'] ?? '' }}"
                                                                    placeholder="e.g., Piece, Sheet, Kg">
                                                            </td>
                                                            <td>
                                                                <input type="number" step="0.01" min="0.01"
                                                                    name="items[{{ $index }}][quantity]"
                                                                    class="form-control form-control-sm qty text-center"
                                                                    value="{{ $item['quantity'] ?? 1 }}" required>
                                                            </td>
                                                            <td>
                                                                <input type="number" step="0.01" min="0"
                                                                    name="items[{{ $index }}][rate_in_rs]"
                                                                    class="form-control form-control-sm rate text-right"
                                                                    value="{{ $item['rate_in_rs'] ?? '' }}" required>
                                                            </td>
                                                            <td>
                                                                <input type="number" step="0.01" min="0"
                                                                    name="items[{{ $index }}][rate_in_amount]"
                                                                    class="form-control form-control-sm rate-amount text-right"
                                                                    value="{{ $item['rate_in_amount'] ?? ($item['rate_in_rs'] ?? '') }}"
                                                                    readonly>
                                                            </td>
                                                            <td>
                                                                <input type="number" step="0.01" min="0"
                                                                    name="items[{{ $index }}][total_amount]"
                                                                    class="form-control form-control-sm total-amount text-right font-weight-bold"
                                                                    value="{{ $item['total_amount'] ?? ($item['quantity'] ?? 1) * ($item['rate_in_rs'] ?? 0) }}"
                                                                    readonly>
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    name="items[{{ $index }}][remarks]"
                                                                    class="form-control form-control-sm"
                                                                    value="{{ $item['remarks'] ?? '' }}"
                                                                    placeholder="Optional remarks">
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-danger delete-item-btn">
                                                                    <i class="fas fa-trash-alt"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr class="item-row" data-index="0">
                                                        <td class="text-center align-middle">1</td>
                                                        <td>
                                                            <textarea name="items[0][description]" class="form-control form-control-sm" rows="2" required></textarea>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="items[0][unit]"
                                                                class="form-control form-control-sm" required
                                                                placeholder="e.g., Piece, Sheet, Kg">
                                                        </td>
                                                        <td>
                                                            <input type="number" step="0.01" min="0.01"
                                                                name="items[0][quantity]"
                                                                class="form-control form-control-sm qty text-center"
                                                                value="1" required>
                                                        </td>
                                                        <td>
                                                            <input type="number" step="0.01" min="0"
                                                                name="items[0][rate_in_rs]"
                                                                class="form-control form-control-sm rate text-right"
                                                                required>
                                                        </td>
                                                        <td>
                                                            <input type="number" step="0.01" min="0"
                                                                name="items[0][rate_in_amount]"
                                                                class="form-control form-control-sm rate-amount text-right"
                                                                readonly>
                                                        </td>
                                                        <td>
                                                            <input type="number" step="0.01" min="0"
                                                                name="items[0][total_amount]"
                                                                class="form-control form-control-sm total-amount text-right font-weight-bold"
                                                                readonly>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="items[0][remarks]"
                                                                class="form-control form-control-sm"
                                                                placeholder="Optional remarks">
                                                        </td>
                                                        <td class="text-center align-middle">
                                                            <button type="button"
                                                                class="btn btn-sm btn-danger delete-item-btn" disabled>
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                            <tfoot class="thead-light">
                                                <tr>
                                                    <th colspan="6" class="text-right">Subtotal:</th>
                                                    <th class="text-right">
                                                        <input type="text" id="subtotal"
                                                            class="form-control form-control-sm text-right font-weight-bold"
                                                            value="{{ isset($printingEstimate) ? number_format($printingEstimate->subtotal, 2) : '0.00' }}"
                                                            readonly>
                                                    </th>
                                                    <th colspan="2"></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Charges & Discounts -->
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="card card-outline card-success mb-4">
                                        <div class="card-header">
                                            <h4 class="card-title mb-0">
                                                <i class="fas fa-plus-circle mr-2"></i> Additional Charges
                                            </h4>
                                        </div>
                                        <div class="card-body">
                                            <!-- VAT -->
                                            <div class="form-group">
                                                <label class="d-block">VAT 13%</label>
                                                <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                    <label
                                                        class="btn btn-outline-primary {{ old('vat_applicable', isset($printingEstimate) ? $printingEstimate->vat_applicable : 'yes') == 'yes' ? 'active' : '' }}">
                                                        <input type="radio" name="vat_applicable" value="yes"
                                                            autocomplete="off"
                                                            {{ old('vat_applicable', isset($printingEstimate) ? $printingEstimate->vat_applicable : 'yes') == 'yes' ? 'checked' : '' }}>
                                                        Applicable
                                                    </label>
                                                    <label
                                                        class="btn btn-outline-primary {{ old('vat_applicable', isset($printingEstimate) ? ($printingEstimate->vat_applicable ? 'yes' : 'no') : 'yes') == 'no' ? 'active' : '' }}">
                                                        <input type="radio" name="vat_applicable" value="no"
                                                            autocomplete="off"
                                                            {{ old('vat_applicable', isset($printingEstimate) ? ($printingEstimate->vat_applicable ? 'yes' : 'no') : 'yes') == 'no' ? 'checked' : '' }}>
                                                        Not Applicable
                                                    </label>
                                                </div>
                                                <div class="mt-2 text-right">
                                                    <strong>VAT Amount: </strong>
                                                    <span id="vat_amount_display"
                                                        class="text-primary">{{ isset($printingEstimate) ? number_format($printingEstimate->vat_amount, 2) : '0.00' }}</span>
                                                </div>
                                            </div>

                                            <!-- Other Charges -->
                                            <div class="form-group">
                                                <label for="delivery_charge">Delivery Charge (NRs)</label>
                                                <input type="number" step="0.01" min="0" id="delivery_charge"
                                                    name="delivery_charge" class="form-control addition text-right"
                                                    value="{{ old('delivery_charge', isset($printingEstimate) ? $printingEstimate->delivery_charge : 0) }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="service_charge">Service Charge (NRs)</label>
                                                <input type="number" step="0.01" min="0" id="service_charge"
                                                    name="service_charge" class="form-control addition text-right"
                                                    value="{{ old('service_charge', isset($printingEstimate) ? $printingEstimate->service_charge : 0) }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="graphic_design">Graphic Design (NRs)</label>
                                                <input type="number" step="0.01" min="0" id="graphic_design"
                                                    name="graphic_design" class="form-control addition text-right"
                                                    value="{{ old('graphic_design', isset($printingEstimate) ? $printingEstimate->graphic_design : 0) }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="card card-outline card-danger mb-4">
                                        <div class="card-header">
                                            <h4 class="card-title mb-0">
                                                <i class="fas fa-minus-circle mr-2"></i> Discounts
                                            </h4>
                                        </div>
                                        <div class="card-body">
                                            @foreach ([
            'government_discount' => 'Government Discount',
            'agency_discount' => 'Agency Discount',
            'cash_discount' => 'Cash Discount',
            'special_discount' => 'Special Discount',
            'premium_discount' => 'Premium Discount',
        ] as $field => $label)
                                                <div class="form-group">
                                                    <label for="{{ $field }}">{{ $label }} (NRs)</label>
                                                    <input type="number" step="0.01" min="0"
                                                        id="{{ $field }}" name="{{ $field }}"
                                                        class="form-control deduction text-right"
                                                        value="{{ old($field, isset($printingEstimate) ? $printingEstimate->$field : 0) }}">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Grand Total Summary -->
                            <div class="card card-outline card-primary mb-4">
                                <div class="card-header bg-gradient-primary text-white">
                                    <h4 class="card-title mb-0">
                                        <i class="fas fa-calculator mr-2"></i> Estimate Summary
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless summary-table">
                                        <tr>
                                            <td><strong>Subtotal</strong></td>
                                            <td class="text-right">NRs <span
                                                    id="display_subtotal">{{ isset($printingEstimate) ? number_format($printingEstimate->subtotal, 2) : '0.00' }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>VAT (13%)</strong></td>
                                            <td class="text-right">NRs <span
                                                    id="display_vat">{{ isset($printingEstimate) ? number_format($printingEstimate->vat_amount, 2) : '0.00' }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total Additions</strong></td>
                                            <td class="text-right text-success">NRs <span id="display_additions">
                                                    @if (isset($printingEstimate))
                                                        {{ number_format($printingEstimate->vat_amount + $printingEstimate->delivery_charge + $printingEstimate->service_charge + $printingEstimate->graphic_design, 2) }}
                                                    @else
                                                        0.00
                                                    @endif
                                                </span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total Deductions</strong></td>
                                            <td class="text-right text-danger">- NRs <span id="display_deductions">
                                                    @if (isset($printingEstimate))
                                                        {{ number_format($printingEstimate->government_discount + $printingEstimate->agency_discount + $printingEstimate->cash_discount + $printingEstimate->special_discount + $printingEstimate->premium_discount, 2) }}
                                                    @else
                                                        0.00
                                                    @endif
                                                </span></td>
                                        </tr>
                                        <tr class="border-top border-bottom bg-light">
                                            <td>
                                                <h4 class="mb-0"><strong>GRAND TOTAL</strong></h4>
                                            </td>
                                            <td class="text-right">
                                                <h3 class="mb-0 font-weight-bold text-primary">NRs <span
                                                        id="display_grand_total">{{ isset($printingEstimate) ? number_format($printingEstimate->grand_total, 2) : '0.00' }}</span>
                                                </h3>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <!-- Remarks -->
                            <div class="form-group">
                                <label for="remarks">Remarks / Notes</label>
                                <textarea class="form-control" name="remarks" id="remarks" rows="3"
                                    placeholder="Any additional notes or special instructions...">{{ old('remarks', isset($printingEstimate) ? $printingEstimate->remarks : '') }}</textarea>
                            </div>

                        </div>

                        <div class="card-footer text-right">
                            <button type="submit"
                                class="btn {{ isset($printingEstimate) ? 'btn-warning' : 'btn-primary' }} btn-lg">
                                <i class="fas fa-save mr-2"></i> {{ isset($printingEstimate) ? 'Update' : 'Submit' }}
                                Estimate
                            </button>
                            <a href="{{ route('printing-estimates.index') }}" class="btn btn-secondary btn-lg ml-2">
                                <i class="fas fa-times mr-2"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <style>
        .summary-table td {
            padding: 0.75rem 1rem;
        }

        .summary-table td:first-child {
            width: 50%;
        }

        .text-right {
            text-align: right !important;
        }

        .table th {
            font-size: 0.85rem;
            white-space: nowrap;
        }

        .card-title {
            font-size: 1.1rem;
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            margin: 0;
        }
    </style>
@endpush

@push('js')
    <script>
        $(document).ready(function() {
            let itemIndex = {{ $itemCount }};

            // Add item row
            $('#addItemBtn').click(function() {
                const newRow = `
            <tr class="item-row" data-index="${itemIndex}">
                <td class="text-center align-middle">${itemIndex + 1}</td>
                <td>
                    <textarea name="items[${itemIndex}][description]" 
                              class="form-control form-control-sm" 
                              rows="2" required></textarea>
                </td>
                <td>
                    <input type="text" name="items[${itemIndex}][unit]" 
                           class="form-control form-control-sm" required
                           placeholder="e.g., Piece, Sheet, Kg">
                </td>
                <td>
                    <input type="number" step="0.01" min="0.01" 
                           name="items[${itemIndex}][quantity]" 
                           class="form-control form-control-sm qty text-center" 
                           value="1" required>
                </td>
                <td>
                    <input type="number" step="0.01" min="0" 
                           name="items[${itemIndex}][rate_in_rs]" 
                           class="form-control form-control-sm rate text-right" 
                           required>
                </td>
                <td>
                    <input type="number" step="0.01" min="0" 
                           name="items[${itemIndex}][rate_in_amount]" 
                           class="form-control form-control-sm rate-amount text-right"
                           readonly>
                </td>
                <td>
                    <input type="number" step="0.01" min="0" 
                           name="items[${itemIndex}][total_amount]" 
                           class="form-control form-control-sm total-amount text-right font-weight-bold"
                           readonly>
                </td>
                <td>
                    <input type="text" name="items[${itemIndex}][remarks]" 
                           class="form-control form-control-sm"
                           placeholder="Optional remarks">
                </td>
                <td class="text-center align-middle">
                    <button type="button" class="btn btn-sm btn-danger delete-item-btn">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>`;

                $('#itemsTbody').append(newRow);
                itemIndex++;
                updateDeleteButtons();
                calculateAll();
            });

            // Remove item row
            $(document).on('click', '.delete-item-btn', function() {
                if ($('.item-row').length > 1) {
                    $(this).closest('tr').remove();
                    reindexRows();
                    updateDeleteButtons();
                    calculateAll();
                }
            });

            // Reindex rows after deletion
            function reindexRows() {
                $('.item-row').each(function(index) {
                    $(this).find('td:first').text(index + 1);
                    $(this).find('input, textarea').each(function() {
                        let name = $(this).attr('name');
                        if (name?.includes('items[')) {
                            $(this).attr('name', name.replace(/items\[\d+\]/, `items[${index}]`));
                        }
                    });
                });
            }

            // Update delete buttons state
            function updateDeleteButtons() {
                const canDelete = $('.item-row').length > 1;
                $('.delete-item-btn').prop('disabled', !canDelete)
                    .toggleClass('btn-danger', canDelete)
                    .toggleClass('btn-secondary', !canDelete);
            }

            // Format number
            function formatNumber(num) {
                return num.toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            // Calculate row total
            function calculateRowTotal($row) {
                const qty = parseFloat($row.find('.qty').val()) || 0;
                const rate = parseFloat($row.find('.rate').val()) || 0;
                const total = qty * rate;

                $row.find('.rate-amount').val(formatNumber(rate));
                $row.find('.total-amount').val(formatNumber(total));

                return total;
            }

            // Calculate all totals
            function calculateAll() {
                let subtotal = 0;

                // Calculate items subtotal
                $('.item-row').each(function() {
                    subtotal += calculateRowTotal($(this));
                });

                // Update subtotal display
                $('#subtotal').val(formatNumber(subtotal));
                $('#display_subtotal').text(formatNumber(subtotal));

                // Calculate VAT
                const vatRate = $('input[name="vat_applicable"]:checked').val() === 'yes' ? 0.13 : 0;
                const vat = subtotal * vatRate;
                $('#vat_amount_display').text(formatNumber(vat));
                $('#display_vat').text(formatNumber(vat));

                // Calculate additions
                let additions = vat;
                $('.addition').each(function() {
                    additions += parseFloat($(this).val()) || 0;
                });
                $('#display_additions').text(formatNumber(additions));

                // Calculate deductions
                let deductions = 0;
                $('.deduction').each(function() {
                    deductions += parseFloat($(this).val()) || 0;
                });
                $('#display_deductions').text(formatNumber(deductions));

                // Calculate grand total
                const grandTotal = subtotal + additions - deductions;
                $('#display_grand_total').text(formatNumber(grandTotal));
            }

            // Live calculation on input
            $(document).on('input', '.qty, .rate, .addition, .deduction, input[name="vat_applicable"]',
                calculateAll);

            // Initialize
            updateDeleteButtons();
            calculateAll();

            // Form validation
            $('#printingEstimateForm').on('submit', function(e) {
                let valid = true;
                $('input[required], textarea[required]').each(function() {
                    if (!$(this).val().trim()) {
                        valid = false;
                        $(this).addClass('is-invalid');
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });

                if (!valid) {
                    e.preventDefault();
                    alert('Please complete all required fields (marked with *).');
                }
            });
        });
    </script>
@endpush
