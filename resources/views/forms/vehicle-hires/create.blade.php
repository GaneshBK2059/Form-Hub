@extends('adminlte::page')

@section('title', 'Create Vehicle Hire Quotation')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-file-invoice-dollar mr-2"></i>
                            Create New Vehicle Hire Quotation
                        </h3>
                    </div>

                    <form action="{{ route('vehicle-hires.store') }}" method="POST" id="vehicleHireForm">
                        @csrf

                        <div class="card-body">

                            <!-- Company Header -->
                            <div class="text-center mb-5">
                                <h2 class="font-weight-bold text-primary mb-1">
                                    GTT 1 - Gangamala Tours and Travels
                                </h2>
                                <h5 class="text-muted">Vehicle Hire Quotation</h5>
                                <small class="text-muted">Professional • Reliable • Comfortable Journeys</small>
                            </div>

                            <!-- Quotation Date -->
                            <div class="row mb-4">
                                <div class="col-md-6 col-lg-5">
                                    <div class="form-group">
                                        <label for="date" class="font-weight-bold">Quotation Date <span
                                                class="text-danger">*</span></label>
                                        <input type="date" class="form-control form-control-sm" id="date"
                                            name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                                        @error('date')
                                            <span class="text-danger small d-block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Items Table - Core Business Logic -->
                            <div class="card card-outline card-info mb-4">
                                <div class="card-header">
                                    <h4 class="card-title"><i class="fas fa-route mr-2"></i> Trip Details</h4>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-sm btn-success" id="addItemBtn">
                                            <i class="fas fa-plus mr-1"></i> Add Trip Leg
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body p-0 table-responsive">
                                    <table class="table table-bordered table-hover table-sm mb-0" id="itemsTable">
                                        <thead class="thead-light">
                                            <tr>
                                                <th class="text-center">#</th>
                                                <th>Description <span class="text-danger">*</span></th>
                                                <th>From <span class="text-danger">*</span></th>
                                                <th>To <span class="text-danger">*</span></th>
                                                <th class="text-right">Rate / Trip (NRs) <span class="text-danger">*</span>
                                                </th>
                                                <th class="text-right">Night Halt (NRs)</th>
                                                <th class="text-center">Qty <span class="text-danger">*</span></th>
                                                <th class="text-right">Line Total (NRs)</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="itemsTbody">
                                            <!-- First row is static, others dynamic -->
                                            <tr class="item-row" data-index="0">
                                                <td class="text-center align-middle">1</td>
                                                <td><input type="text" name="items[0][description]"
                                                        class="form-control form-control-sm" required></td>
                                                <td><input type="text" name="items[0][from_location]"
                                                        class="form-control form-control-sm" required></td>
                                                <td><input type="text" name="items[0][to_location]"
                                                        class="form-control form-control-sm" required></td>
                                                <td><input type="number" step="0.01" min="0"
                                                        name="items[0][rate_per_tips]"
                                                        class="form-control form-control-sm rate text-right" required></td>
                                                <td><input type="number" step="0.01" min="0"
                                                        name="items[0][night_stay]"
                                                        class="form-control form-control-sm night-stay text-right"></td>
                                                <td><input type="number" min="1" name="items[0][quantity]"
                                                        class="form-control form-control-sm qty text-center" value="1"
                                                        required></td>
                                                <td><input type="text"
                                                        class="form-control form-control-sm row-total text-right font-weight-bold"
                                                        readonly></td>
                                                <td class="text-center align-middle">
                                                    <button type="button" class="btn btn-sm btn-danger delete-row"
                                                        disabled>
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tfoot class="thead-light">
                                            <tr>
                                                <th colspan="7" class="text-right">Subtotal:</th>
                                                <th class="text-right">
                                                    <input type="text" id="subtotal"
                                                        class="form-control form-control-sm text-right font-weight-bold"
                                                        readonly>
                                                </th>
                                                <th></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <!-- Route / Districts -->
                            <div class="card card-outline card-secondary mb-4">
                                <div class="card-header">
                                    <h4 class="card-title"><i class="fas fa-map-marked-alt mr-2"></i> Route & Coverage</h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="districts_to_cover">Districts Covered (comma separated)</label>
                                        <textarea class="form-control" name="districts_to_cover" id="districts_to_cover" rows="2"
                                            placeholder="e.g. Kathmandu, Chitwan, Pokhara, Mustang">{{ old('districts_to_cover') }}</textarea>
                                        <small class="form-text text-muted">
                                            All prices include fuel, driver, driver's meals & accommodation, AC, maintenance
                                            & tolls.
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <!-- Taxes -->
                            <div class="card card-outline card-warning mb-4">
                                <div class="card-header">
                                    <h4 class="card-title"><i class="fas fa-percentage mr-2"></i> Tax Configuration</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="d-block">VAT (13%)</label>
                                            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                <label class="btn btn-outline-primary active">
                                                    <input type="radio" name="vat_applicable" value="yes"
                                                        autocomplete="off" checked> Yes
                                                </label>
                                                <label class="btn btn-outline-primary">
                                                    <input type="radio" name="vat_applicable" value="no"
                                                        autocomplete="off"> No
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="d-block">Other Taxes / Levies</label>
                                            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                <label class="btn btn-outline-primary">
                                                    <input type="radio" name="other_taxes" value="yes"
                                                        autocomplete="off"> Yes
                                                </label>
                                                <label class="btn btn-outline-primary active">
                                                    <input type="radio" name="other_taxes" value="no"
                                                        autocomplete="off" checked> No
                                                </label>
                                            </div>
                                            <textarea class="form-control mt-2" id="other_taxes_details" name="other_taxes_details" rows="2"
                                                placeholder="Specify nature & rate (e.g. Tourism Service Tax 10%)" style="display:none;">{{ old('other_taxes_details') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Additions & Deductions (side by side) -->
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="card card-outline card-success mb-4">
                                        <div class="card-header">
                                            <h4 class="card-title"><i class="fas fa-plus-circle mr-2"></i>Additional
                                                Charges</h4>
                                        </div>
                                        <div class="card-body">
                                            @foreach (['delivery_charge' => 'Delivery / Pickup Charge', 'service_charge' => 'Service Charge', 'graphic_design' => 'Design & Printing'] as $field => $label)
                                                <div class="form-group">
                                                    <label for="{{ $field }}">{{ $label }} (NRs)</label>
                                                    <input type="number" step="0.01" min="0"
                                                        id="{{ $field }}" name="{{ $field }}"
                                                        class="form-control addition text-right"
                                                        value="{{ old($field, 0) }}">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="card card-outline card-danger mb-4">
                                        <div class="card-header">
                                            <h4 class="card-title"><i class="fas fa-minus-circle mr-2"></i>Discounts /
                                                Deductions</h4>
                                        </div>
                                        <div class="card-body">
                                            @foreach ([
            'government_discount' => 'Government Discount',
            'agency_discount' => 'Agency / Partner Discount',
            'cash_discount' => 'Cash / Early Payment Discount',
            'special_discount' => 'Special / Promotional Discount',
            'premium_discount' => 'Premium Client Discount',
        ] as $field => $label)
                                                <div class="form-group">
                                                    <label for="{{ $field }}">{{ $label }} (NRs)</label>
                                                    <input type="number" step="0.01" min="0"
                                                        id="{{ $field }}" name="{{ $field }}"
                                                        class="form-control deduction text-right"
                                                        value="{{ old($field, 0) }}">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Grand Summary (highlight) -->
                            <div class="card card-outline card-primary mb-4">
                                <div class="card-header bg-gradient-primary text-white">
                                    <h4 class="card-title"><i class="fas fa-calculator mr-2"></i> Quotation Summary</h4>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless summary-table">
                                        <tr>
                                            <td><strong>Subtotal</strong></td>
                                            <td class="text-right">NRs <span id="display_subtotal">0.00</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>VAT (13%)</strong></td>
                                            <td class="text-right">NRs <span id="display_vat">0.00</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total Additions</strong></td>
                                            <td class="text-right text-success">NRs <span
                                                    id="display_additions">0.00</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total Deductions</strong></td>
                                            <td class="text-right text-danger">- NRs <span
                                                    id="display_deductions">0.00</span></td>
                                        </tr>
                                        <tr class="border-top border-bottom bg-light">
                                            <td>
                                                <h4 class="mb-0"><strong>GRAND TOTAL</strong></h4>
                                            </td>
                                            <td class="text-right">
                                                <h3 class="mb-0 font-weight-bold text-primary">NRs <span
                                                        id="display_grand_total">0.00</span></h3>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <!-- Terms & Notes -->
                            <div class="card card-outline card-secondary mb-4">
                                <div class="card-header">
                                    <h4 class="card-title"><i class="fas fa-file-signature mr-2"></i> Terms, Validity &
                                        Notes</h4>
                                </div>
                                <div class="card-body">
                                    <textarea class="form-control" name="terms_notes" rows="5"
                                        placeholder="Validity: 30 days | Payment terms: 50% advance...">{{ old('terms_notes') }}</textarea>
                                </div>
                            </div>

                        </div>

                        <div class="card-footer bg-light">
                            <button type="submit" class="btn btn-lg btn-primary px-5">
                                <i class="fas fa-save mr-2"></i> Save & Generate Quotation
                            </button>
                            <button type="button" class="btn btn-lg btn-outline-secondary px-4 ml-2"
                                onclick="window.print()">
                                <i class="fas fa-print mr-2"></i> Print Preview
                            </button>
                            <a href="{{ route('vehicle-hires.index') }}"
                                class="btn btn-lg btn-outline-danger px-4 ml-2 float-right">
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

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            margin: 0;
        }

        .form-control-sm {
            height: calc(1.8em + 0.5rem + 2px);
        }
    </style>
@endpush

@push('js')
    <script>
        let itemIndex = 1;

        $(document).ready(function() {
            calculateAll();
            updateDeleteButtons();

            // Other taxes toggle
            $('input[name="other_taxes"]').on('change', function() {
                $('#other_taxes_details').toggle(this.value === 'yes');
            }).trigger('change'); // initial state

            // VAT change
            $('input[name="vat_applicable"]').on('change', calculateAll);
        });

        // Add row
        $('#addItemBtn').click(function() {
            const tbody = $('#itemsTbody');
            const newRow = `
            <tr class="item-row" data-index="${itemIndex}">
                <td class="text-center align-middle">${itemIndex + 1}</td>
                <td><input type="text" name="items[${itemIndex}][description]" class="form-control form-control-sm" required></td>
                <td><input type="text" name="items[${itemIndex}][from_location]" class="form-control form-control-sm" required></td>
                <td><input type="text" name="items[${itemIndex}][to_location]" class="form-control form-control-sm" required></td>
                <td><input type="number" step="0.01" min="0" name="items[${itemIndex}][rate_per_tips]" class="form-control form-control-sm rate text-right" required></td>
                <td><input type="number" step="0.01" min="0" name="items[${itemIndex}][night_stay]" class="form-control form-control-sm night-stay text-right"></td>
                <td><input type="number" min="1" name="items[${itemIndex}][quantity]" class="form-control form-control-sm qty text-center" value="1" required></td>
                <td><input type="text" class="form-control form-control-sm row-total text-right font-weight-bold" readonly></td>
                <td class="text-center align-middle">
                    <button type="button" class="btn btn-sm btn-danger delete-row">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>`;

            tbody.append(newRow);
            itemIndex++;

            updateDeleteButtons();
            calculateAll();

            // Focus new row
            tbody.find('tr:last-child input[name$="[description]"]').focus();
        });

        // Delete row
        $(document).on('click', '.delete-row', function() {
            if ($('.item-row').length <= 1) {
                alert('At least one trip leg is required.');
                return;
            }
            if (!confirm('Remove this trip leg?')) return;

            $(this).closest('tr').remove();
            reindexRows();
            updateDeleteButtons();
            calculateAll();
        });

        function reindexRows() {
            $('.item-row').each(function(index) {
                $(this).find('td:first').text(index + 1);
                $(this).find('input').each(function() {
                    let name = $(this).attr('name');
                    if (name?.includes('items[')) {
                        $(this).attr('name', name.replace(/items\[\d+\]/, `items[${index}]`));
                    }
                });
            });
        }

        function updateDeleteButtons() {
            const canDelete = $('.item-row').length > 1;
            $('.delete-row').prop('disabled', !canDelete)
                .toggleClass('btn-danger', canDelete)
                .toggleClass('btn-secondary', !canDelete);
        }

        function formatNumber(num) {
            return num.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function calculateRowTotal($row) {
            const rate = parseFloat($row.find('.rate').val()) || 0;
            const qty = parseInt($row.find('.qty').val()) || 1;
            const total = rate * qty;
            $row.find('.row-total').val(formatNumber(total));
            return total;
        }

        function calculateAll() {
            let subtotal = 0;
            $('.item-row').each(function() {
                subtotal += calculateRowTotal($(this));
            });

            $('#subtotal').val(formatNumber(subtotal));
            $('#display_subtotal').text(formatNumber(subtotal));

            const vatRate = $('input[name="vat_applicable"]:checked').val() === 'yes' ? 0.13 : 0;
            const vat = subtotal * vatRate;
            $('#display_vat').text(formatNumber(vat));

            let additions = vat;
            $('.addition').each(function() {
                additions += parseFloat($(this).val()) || 0;
            });
            $('#display_additions').text(formatNumber(additions));

            let deductions = 0;
            $('.deduction').each(function() {
                deductions += parseFloat($(this).val()) || 0;
            });
            $('#display_deductions').text(formatNumber(deductions));

            const grandTotal = subtotal + additions - deductions;
            $('#display_grand_total').text(formatNumber(grandTotal));
        }

        // Live calculation
        $(document).on('input', '.rate, .qty, .night-stay, .addition, .deduction', calculateAll);

        // Basic client-side required check
        $('#vehicleHireForm').on('submit', function(e) {
            let valid = true;
            $('input[required]').each(function() {
                if (!$(this).val().trim()) {
                    valid = false;
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            if (!valid) {
                e.preventDefault();
                alert('Please complete all required fields.');
            }
        });
    </script>
@endpush
