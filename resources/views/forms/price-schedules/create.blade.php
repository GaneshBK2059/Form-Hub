@extends('adminlte::page')

@section('title', isset($priceSchedule) ? 'Edit Price Schedule' : 'Create Price Schedule')

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">
                    <i class="fas fa-file-invoice-dollar mr-2"></i>
                    {{ isset($priceSchedule) ? 'Edit Price Schedule' : 'New Price Schedule' }}
                </h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('price-schedules.index') }}">Price Schedules</a></li>
                    <li class="breadcrumb-item active">
                        {{ isset($priceSchedule) ? 'Edit #' . $priceSchedule->reference_no : 'Create' }}</li>
                </ol>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <form method="POST"
            action="{{ isset($priceSchedule) ? route('price-schedules.update', $priceSchedule) : route('price-schedules.store') }}"
            id="priceScheduleForm">
            @csrf
            @if (isset($priceSchedule))
                @method('PUT')
            @endif

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit mr-2"></i>
                        Bidder Information
                    </h3>
                    @if (isset($priceSchedule))
                        <div class="card-tools">
                            <span
                                class="badge badge-{{ $priceSchedule->status_color }}">{{ strtoupper($priceSchedule->status) }}</span>
                        </div>
                    @endif
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="bidder_name" class="required">Bidder Name</label>
                                <input type="text" name="bidder_name" id="bidder_name"
                                    class="form-control @error('bidder_name') is-invalid @enderror"
                                    value="{{ old('bidder_name', $priceSchedule->bidder_name ?? '') }}"
                                    placeholder="Enter full name of bidder" required>
                                @error('bidder_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="invitation_no">Invitation for Bid No.</label>
                                <input type="text" name="invitation_no" id="invitation_no"
                                    class="form-control @error('invitation_no') is-invalid @enderror"
                                    value="{{ old('invitation_no', $priceSchedule->invitation_no ?? '') }}"
                                    placeholder="e.g., IFB-2024-001">
                                @error('invitation_no')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="signed_by">Signed By</label>
                                <input type="text" name="signed_by" id="signed_by"
                                    class="form-control @error('signed_by') is-invalid @enderror"
                                    value="{{ old('signed_by', $priceSchedule->signed_by ?? '') }}"
                                    placeholder="Authorized signatory name">
                                @error('signed_by')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="capacity">Capacity</label>
                                <input type="text" name="capacity" id="capacity"
                                    class="form-control @error('capacity') is-invalid @enderror"
                                    value="{{ old('capacity', $priceSchedule->capacity ?? '') }}"
                                    placeholder="e.g., Director, CEO">
                                @error('capacity')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="bid_date">Date</label>
                                <input type="date" name="bid_date" id="bid_date"
                                    class="form-control @error('bid_date') is-invalid @enderror"
                                    value="{{ old('bid_date', isset($priceSchedule) ? $priceSchedule->bid_date->format('Y-m-d') : now()->format('Y-m-d')) }}">
                                @error('bid_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="organization">On behalf of</label>
                                <input type="text" name="organization" id="organization"
                                    class="form-control @error('organization') is-invalid @enderror"
                                    value="{{ old('organization', $priceSchedule->organization ?? '') }}"
                                    placeholder="Company/Organization name">
                                @error('organization')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Price Schedule Items --}}
            <div class="card card-info card-outline">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        <i class="fas fa-list-ol mr-2"></i>
                        Price Schedule Items
                    </h3>
                    <button type="button" class="btn btn-sm btn-success" id="addItemBtn">
                        <i class="fas fa-plus mr-1"></i> Add Item
                    </button>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0" id="itemsTable">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%" class="text-center">#</th>
                                    <th width="30%">Item Description <span class="text-danger">*</span></th>
                                    <th width="15%">Country of Origin</th>
                                    <th width="10%" class="text-center">Quantity <span class="text-danger">*</span>
                                    </th>
                                    <th width="15%" class="text-right">Unit Price (NRs) <span
                                            class="text-danger">*</span></th>
                                    <th width="15%" class="text-right">Total (NRs)</th>
                                    <th width="10%" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="itemsTbody">
                                @php
                                    $items = old(
                                        'items',
                                        isset($priceSchedule) ? $priceSchedule->items->toArray() : [],
                                    );
                                    $itemCount = count($items);
                                @endphp

                                @if ($itemCount > 0)
                                    @foreach ($items as $index => $item)
                                        <tr class="item-row" data-index="{{ $index }}">
                                            <td class="text-center align-middle serial">{{ $index + 1 }}</td>
                                            <td>
                                                <input type="text" name="items[{{ $index }}][item_description]"
                                                    class="form-control form-control-sm item-description"
                                                    value="{{ $item['item_description'] ?? '' }}"
                                                    placeholder="Enter item description" required>
                                            </td>
                                            <td>
                                                <input type="text"
                                                    name="items[{{ $index }}][country_of_origin]"
                                                    class="form-control form-control-sm"
                                                    value="{{ $item['country_of_origin'] ?? '' }}"
                                                    placeholder="e.g., Nepal">
                                            </td>
                                            <td>
                                                <input type="number" name="items[{{ $index }}][quantity]"
                                                    class="form-control form-control-sm quantity text-center"
                                                    min="1" step="1" value="{{ $item['quantity'] ?? '' }}"
                                                    placeholder="0" required>
                                            </td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">NRs</span>
                                                    </div>
                                                    <input type="number" name="items[{{ $index }}][unit_price]"
                                                        class="form-control form-control-sm unit-price text-right"
                                                        step="0.01" min="0"
                                                        value="{{ $item['unit_price'] ?? '' }}" placeholder="0.00"
                                                        required>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">NRs</span>
                                                    </div>
                                                    <input type="text" name="items[{{ $index }}][total_price]"
                                                        class="form-control form-control-sm item-total text-right bg-light"
                                                        value="{{ $item['total_price'] ?? '' }}" readonly>
                                                </div>
                                            </td>
                                            <td class="text-center align-middle">
                                                <button type="button" class="btn btn-sm btn-danger delete-item-btn">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr class="item-row" data-index="0">
                                        <td class="text-center align-middle serial">1</td>
                                        <td>
                                            <input type="text" name="items[0][item_description]"
                                                class="form-control form-control-sm item-description"
                                                placeholder="Enter item description" required>
                                        </td>
                                        <td>
                                            <input type="text" name="items[0][country_of_origin]"
                                                class="form-control form-control-sm" placeholder="e.g., Nepal">
                                        </td>
                                        <td>
                                            <input type="number" name="items[0][quantity]"
                                                class="form-control form-control-sm quantity text-center" min="1"
                                                step="1" placeholder="0" required>
                                        </td>
                                        <td>
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">NRs</span>
                                                </div>
                                                <input type="number" name="items[0][unit_price]"
                                                    class="form-control form-control-sm unit-price text-right"
                                                    step="0.01" min="0" placeholder="0.00" required>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">NRs</span>
                                                </div>
                                                <input type="text" name="items[0][total_price]"
                                                    class="form-control form-control-sm item-total text-right bg-light"
                                                    readonly value="0.00">
                                            </div>
                                        </td>
                                        <td class="text-center align-middle">
                                            <button type="button" class="btn btn-sm btn-danger delete-item-btn" disabled>
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Summary Section --}}
            <div class="card card-success card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calculator mr-2"></i>
                        Summary
                    </h3>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-primary">
                                    <i class="fas fa-cubes"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Items Count</span>
                                    <span class="info-box-number" id="itemsCount">{{ $itemCount }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="total">Subtotal (NRs)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">NRs</span>
                                    </div>
                                    <input type="text" id="total" name="total"
                                        class="form-control text-right font-weight-bold"
                                        value="{{ old('total', isset($priceSchedule) ? number_format($priceSchedule->subtotal, 2) : '0.00') }}"
                                        readonly>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="vat">VAT (NRs)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">NRs</span>
                                    </div>
                                    <input type="number" id="vat" name="vat" class="form-control text-right"
                                        step="0.01" min="0"
                                        value="{{ old('vat', isset($priceSchedule) ? $priceSchedule->vat_amount : '') }}"
                                        placeholder="0.00">
                                </div>
                                <small class="form-text text-muted">
                                    13% of subtotal: <span id="vatSuggestion">NRs 0.00</span>
                                </small>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="grand_total">Grand Total (NRs)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">NRs</span>
                                    </div>
                                    <input type="text" id="grand_total" name="grand_total"
                                        class="form-control text-right font-weight-bold bg-success text-white"
                                        value="{{ old('grand_total', isset($priceSchedule) ? number_format($priceSchedule->grand_total, 2) : '0.00') }}"
                                        readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="notes">Additional Notes</label>
                                <textarea name="notes" id="notes" class="form-control" rows="3"
                                    placeholder="Any additional notes or terms...">{{ old('notes', $priceSchedule->notes ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-footer text-right">
                    <a href="{{ route('price-schedules.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times mr-2"></i> Cancel
                    </a>

                    @if (isset($priceSchedule))
                        <button type="button" class="btn btn-warning" onclick="window.print()">
                            <i class="fas fa-print mr-2"></i> Print
                        </button>

                        <a href="{{ route('price-schedules.show', $priceSchedule) }}" class="btn btn-info">
                            <i class="fas fa-eye mr-2"></i> View
                        </a>
                    @endif

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>
                        {{ isset($priceSchedule) ? 'Update' : 'Submit' }} Price Schedule
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('css')
    <style>
        .required:after {
            content: " *";
            color: #dc3545;
        }

        .item-row:hover {
            background-color: #f8f9fa;
        }

        .item-row td {
            vertical-align: middle !important;
        }

        .info-box {
            min-height: 80px;
            border-radius: .25rem;
        }

        .info-box-icon {
            border-radius: .25rem 0 0 .25rem;
            width: 70px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .info-box-content {
            padding: 10px;
        }

        .info-box-text {
            font-size: 14px;
            color: #6c757d;
        }

        .info-box-number {
            font-size: 24px;
            font-weight: bold;
            color: #343a40;
        }

        .form-control-sm {
            height: calc(1.8125rem + 2px);
            padding: .25rem .5rem;
            font-size: .875rem;
            line-height: 1.5;
        }

        .input-group-sm>.form-control,
        .input-group-sm>.input-group-prepend>.input-group-text {
            height: calc(1.8125rem + 2px);
            padding: .25rem .5rem;
            font-size: .875rem;
            line-height: 1.5;
        }

        .table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        .table td {
            font-size: 14px;
        }

        .sticky-header {
            position: sticky;
            top: 0;
            background: white;
            z-index: 10;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
        }
    </style>
@endpush

@push('js')
    <script>
        $(document).ready(function() {
            let itemIndex = {{ $itemCount }};

            function formatCurrency(amount) {
                return parseFloat(amount).toLocaleString('en-NP', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            function parseCurrency(value) {
                return parseFloat(value.replace(/,/g, '')) || 0;
            }

            function calculateRowTotal(row) {
                const $row = $(row);
                const quantity = parseFloat($row.find('.quantity').val()) || 0;
                const unitPrice = parseFloat($row.find('.unit-price').val()) || 0;
                const total = quantity * unitPrice;

                $row.find('.item-total').val(formatCurrency(total));
                calculateSummary();
            }

            function calculateSummary() {
                let subtotal = 0;

                $('.item-row').each(function() {
                    const rowTotal = parseCurrency($(this).find('.item-total').val());
                    subtotal += rowTotal;
                });

                const vat = parseFloat($('#vat').val()) || 0;
                const vatSuggestion = subtotal * 0.13;
                const grandTotal = subtotal + vat;

                $('#total').val(formatCurrency(subtotal));
                $('#vatSuggestion').text('NRs ' + formatCurrency(vatSuggestion));
                $('#grand_total').val(formatCurrency(grandTotal));
            }

            function updateSerialNumbers() {
                $('.item-row').each(function(index) {
                    $(this).find('.serial').text(index + 1);
                    $(this).attr('data-index', index);

                    // Update input names
                    $(this).find('input').each(function() {
                        const name = $(this).attr('name');
                        if (name && name.includes('items[')) {
                            const newName = name.replace(/items\[\d+\]/, `items[${index}]`);
                            $(this).attr('name', newName);
                        }
                    });
                });
                itemIndex = $('.item-row').length;
                $('#itemsCount').text(itemIndex);
            }

            function updateDeleteButtons() {
                const rowCount = $('.item-row').length;
                $('.delete-item-btn')
                    .prop('disabled', rowCount <= 1)
                    .toggleClass('btn-danger', rowCount > 1)
                    .toggleClass('btn-secondary', rowCount <= 1);
            }

            // Add new item row
            $('#addItemBtn').click(function() {
                const newRowHtml = `
            <tr class="item-row" data-index="${itemIndex}">
                <td class="text-center align-middle serial">${itemIndex + 1}</td>
                <td>
                    <input type="text" 
                           name="items[${itemIndex}][item_description]"
                           class="form-control form-control-sm item-description"
                           placeholder="Enter item description"
                           required>
                </td>
                <td>
                    <input type="text" 
                           name="items[${itemIndex}][country_of_origin]"
                           class="form-control form-control-sm"
                           placeholder="e.g., Nepal">
                </td>
                <td>
                    <input type="number" 
                           name="items[${itemIndex}][quantity]"
                           class="form-control form-control-sm quantity text-center"
                           min="1"
                           step="1"
                           placeholder="0"
                           required>
                </td>
                <td>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text">NRs</span>
                        </div>
                        <input type="number" 
                               name="items[${itemIndex}][unit_price]"
                               class="form-control form-control-sm unit-price text-right"
                               step="0.01"
                               min="0"
                               placeholder="0.00"
                               required>
                    </div>
                </td>
                <td>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text">NRs</span>
                        </div>
                        <input type="text" 
                               name="items[${itemIndex}][total_price]"
                               class="form-control form-control-sm item-total text-right bg-light"
                               readonly
                               value="0.00">
                    </div>
                </td>
                <td class="text-center align-middle">
                    <button type="button" class="btn btn-sm btn-danger delete-item-btn">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>`;

                $('#itemsTbody').append(newRowHtml);
                updateSerialNumbers();
                updateDeleteButtons();

                // Focus on new row's description
                $('#itemsTbody tr:last .item-description').focus();
            });

            // Delete item row
            $(document).on('click', '.delete-item-btn', function() {
                if ($('.item-row').length > 1) {
                    if (confirm('Are you sure you want to delete this item?')) {
                        $(this).closest('.item-row').remove();
                        updateSerialNumbers();
                        updateDeleteButtons();
                        calculateSummary();

                        // Show notification
                        toastr.success('Item deleted successfully');
                    }
                }
            });

            // Calculate on input change
            $(document).on('input', '.quantity, .unit-price', function() {
                calculateRowTotal($(this).closest('.item-row'));
            });

            $(document).on('input', '#vat', function() {
                calculateSummary();
            });

            // Auto-calculate VAT when subtotal changes
            $(document).on('change', '#total', function() {
                if (!$('#vat').val()) {
                    const subtotal = parseCurrency($(this).val());
                    const vatSuggestion = subtotal * 0.13;
                    $('#vat').val(vatSuggestion.toFixed(2));
                    calculateSummary();
                }
            });

            // Form validation
            $('#priceScheduleForm').on('submit', function(e) {
                let valid = true;
                let errorMessage = '';

                // Check required fields
                $('input[required]').each(function() {
                    if (!$(this).val().trim()) {
                        valid = false;
                        $(this).addClass('is-invalid');
                        errorMessage = 'Please fill all required fields (marked with *).';
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });

                // Check if at least one item has data
                let hasItemData = false;
                $('.item-row').each(function() {
                    const desc = $(this).find('.item-description').val().trim();
                    const qty = $(this).find('.quantity').val();
                    const price = $(this).find('.unit-price').val();

                    if (desc && qty && price) {
                        hasItemData = true;
                    }
                });

                if (!hasItemData) {
                    valid = false;
                    errorMessage = 'Please add at least one item with complete information.';
                }

                if (!valid) {
                    e.preventDefault();
                    toastr.error(errorMessage);
                    $('html, body').animate({
                        scrollTop: $('.is-invalid').first().offset().top - 100
                    }, 500);
                }
            });

            // Initialize
            calculateSummary();
            updateDeleteButtons();

            // Enable toastr notifications
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "5000"
            };
        });
    </script>
@endpush
