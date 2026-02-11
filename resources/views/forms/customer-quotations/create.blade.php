@extends('adminlte::page')

@section('title', 'GTT 2 - Customer Quotation')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-file-invoice mr-2"></i>
                            <strong>GTT 2 Gangamala Tours and Travels Customers Quotation</strong>
                        </h3>
                    </div>

                    <form action="{{ route('customer-quotations.store') }}" method="POST">
                        @csrf

                        <div class="card-body">
                            <!-- Date Field -->
                            <div class="form-group row">
                                <label for="date" class="col-sm-2 col-form-label">Date:</label>
                                <div class="col-sm-4">
                                    <input type="date" class="form-control" id="date" name="date"
                                        value="{{ old('date', date('Y-m-d')) }}" required>
                                </div>
                            </div>

                            <!-- Items Table -->
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Item Code</th>
                                            <th>Description / Specification</th>
                                            <th>Unit Rate Exclusive of taxes in NPR</th>
                                            <th>Remarks</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemsTableBody">
                                        <tr>
                                            <td>
                                                <input type="text" name="items[0][item_code]"
                                                    class="form-control form-control-sm">
                                            </td>
                                            <td>
                                                <textarea name="items[0][description]" class="form-control form-control-sm" rows="2"
                                                    placeholder="Multiple Choice Options (+)"></textarea>
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" min="0"
                                                    name="items[0][unit_rate]" class="form-control form-control-sm">
                                            </td>
                                            <td>
                                                <input type="text" name="items[0][remarks]"
                                                    class="form-control form-control-sm">
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-danger remove-item" disabled>
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="5" class="text-right">
                                                <button type="button" id="addItem" class="btn btn-sm btn-success">
                                                    <i class="fas fa-plus"></i> Add Item
                                                </button>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <!-- Districts to Cover -->
                            <div class="form-group">
                                <label for="districts_to_cover"><strong>Kindly mention the districts to
                                        cover:</strong></label>
                                <textarea class="form-control" name="districts_to_cover" id="districts_to_cover" rows="2"
                                    placeholder="Enter districts separated by commas"></textarea>
                                <small class="form-text text-muted">
                                    <strong>Note:</strong> The Price should be inclusive of fuel, driver, driver's
                                    accommodation,
                                    air condition, maintenance and other associated cost.
                                </small>
                            </div>

                            <hr>

                            <!-- Tax Application -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="d-block"><strong>VAT Application ?</strong></label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="vat_applicable"
                                                id="vat_yes" value="yes" checked>
                                            <label class="form-check-label" for="vat_yes">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="vat_applicable"
                                                id="vat_no" value="no">
                                            <label class="form-check-label" for="vat_no">No</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="d-block"><strong>Other Taxes Application ?</strong></label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="other_taxes"
                                                id="other_taxes_yes" value="yes">
                                            <label class="form-check-label" for="other_taxes_yes">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="other_taxes"
                                                id="other_taxes_no" value="no" checked>
                                            <label class="form-check-label" for="other_taxes_no">No</label>
                                        </div>
                                        <div id="other_taxes_details_div" style="display: none;">
                                            <textarea class="form-control mt-2" name="other_taxes_details" rows="2"
                                                placeholder="If yes, kindly detail the requirement..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <!-- Quote Validity Requirements -->
                            <div class="card card-info mb-4">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Quote Validity Requirements</h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="quote_validity_description"><strong>Description:</strong></label>
                                        <textarea class="form-control" name="quote_validity_requirements[description]" id="quote_validity_description"
                                            rows="3"></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="quote_validity_note"><strong>Note:</strong></label>
                                        <textarea class="form-control" name="quote_validity_requirements[note]" id="quote_validity_note" rows="2"></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Vendor Eligibility Requirements -->
                            <div class="card card-warning mb-4">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Vendor Eligibility Requirements</h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="vendor_eligibility_description"><strong>Description:</strong></label>
                                        <textarea class="form-control" name="vendor_eligibility_requirements[description]"
                                            id="vendor_eligibility_description" rows="3"></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="vendor_eligibility_note"><strong>Note:</strong></label>
                                        <textarea class="form-control" name="vendor_eligibility_requirements[note]" id="vendor_eligibility_note"
                                            rows="2"></textarea>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="card-footer text-right">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane mr-2"></i> Submit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            let itemCount = 1;

            // Add item row
            $('#addItem').click(function() {
                const newRow = `
            <tr>
                <td>
                    <input type="text" name="items[${itemCount}][item_code]" 
                           class="form-control form-control-sm">
                </td>
                <td>
                    <textarea name="items[${itemCount}][description]" 
                              class="form-control form-control-sm" rows="2" 
                              placeholder="Multiple Choice Options (+)"></textarea>
                </td>
                <td>
                    <input type="number" step="0.01" min="0" 
                           name="items[${itemCount}][unit_rate]" 
                           class="form-control form-control-sm">
                </td>
                <td>
                    <input type="text" name="items[${itemCount}][remarks]" 
                           class="form-control form-control-sm">
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger remove-item">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>`;

                $('#itemsTableBody').append(newRow);
                itemCount++;
                updateRemoveButtons();
            });

            // Remove item row
            $(document).on('click', '.remove-item', function() {
                if ($('#itemsTableBody tr').length > 1) {
                    $(this).closest('tr').remove();
                    updateRemoveButtons();
                }
            });

            // Update remove buttons state
            function updateRemoveButtons() {
                const rows = $('#itemsTableBody tr');
                rows.find('.remove-item').prop('disabled', rows.length <= 1);
            }

            // Toggle other taxes details
            $('input[name="other_taxes"]').change(function() {
                if ($(this).val() === 'yes') {
                    $('#other_taxes_details_div').show();
                } else {
                    $('#other_taxes_details_div').hide();
                }
            });

            // Initialize
            updateRemoveButtons();
        });
    </script>
@endpush

@push('css')
    <style>
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }

        .card-title {
            color: #333;
            font-weight: bold;
        }

        label {
            font-weight: 500;
        }

        textarea.form-control {
            resize: vertical;
        }
    </style>
@endpush
