@extends('adminlte::page')

@section('title', isset($financialProposal) ? 'Edit Financial Proposal' : 'Create Financial Proposal')

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">{{ isset($financialProposal) ? 'Edit' : 'Create' }} Financial Proposal</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('financial-proposals.index') }}">Proposals</a></li>
                    <li class="breadcrumb-item active">
                        {{ isset($financialProposal) ? 'Edit #' . $financialProposal->id : 'New Submission' }}</li>
                </ol>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="container-fluid">
        <form
            action="{{ isset($financialProposal) ? route('financial-proposals.update', $financialProposal) : route('financial-proposals.store') }}"
            method="POST" id="financialProposalForm">
            @csrf
            @if (isset($financialProposal))
                @method('PUT')
            @endif

            <div class="card {{ isset($financialProposal) ? 'card-warning' : 'card-primary' }} card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-invoice-dollar mr-2"></i>
                        {{ isset($financialProposal) ? 'Edit' : 'Pickup & Drop Basis – Vehicle Rates Proposal' }}
                    </h3>
                </div>

                <div class="card-body">
                    <!-- Basic Info -->
                    <div class="row">
                        <div class="col-md-4 col-sm-6">
                            <div class="form-group">
                                <label>Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="date"
                                    value="{{ old('date', isset($financialProposal) ? $financialProposal->date->format('Y-m-d') : now()->format('Y-m-d')) }}"
                                    required>
                                @error('date')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-8 col-sm-6">
                            <div class="form-group">
                                <label>Company / Firm Name</label>
                                <input type="text" class="form-control" name="company_name"
                                    value="{{ old('company_name', isset($financialProposal) ? $financialProposal->company_name : '') }}"
                                    placeholder="e.g. Himalayan Motors Pvt. Ltd." maxlength="120">
                                @error('company_name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Rates Table -->
                    <div class="card card-outline card-info">
                        <div class="card-header bg-info">
                            <h3 class="card-title"><i class="fas fa-route mr-2"></i> Route & Vehicle Rates (per KM)</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-sm btn-success" id="addRouteBtn">
                                    <i class="fas fa-plus"></i> Add Route
                                </button>
                            </div>
                        </div>

                        <div class="card-body table-responsive p-0" style="max-height: 500px;">
                            <table class="table table-bordered table-hover table-sm mb-0 text-nowrap" id="routesTable">
                                <thead class="thead-light sticky-top">
                                    <tr>
                                        <th class="text-center" style="width:40px;">#</th>
                                        <th style="min-width:140px;">From <span class="text-danger">*</span></th>
                                        <th style="min-width:140px;">To <span class="text-danger">*</span></th>
                                        <th style="min-width:110px;">District</th>

                                        <!-- Grouped vehicle columns -->
                                        <th class="bg-light text-center" colspan="2">Mahendra Scorpio</th>
                                        <th class="bg-light text-center" colspan="1">Sedan</th>
                                        <th class="bg-light text-center" colspan="2">Pickup / SUV</th>
                                        <th class="bg-light text-center" colspan="3">Bus / Coach</th>
                                        <th class="text-center">Rate/km<br>(Any vehicle)</th>
                                        <th class="text-center" style="min-width:140px;">Remarks</th>
                                        <th class="text-center" style="width:50px;">Action</th>
                                    </tr>
                                    <tr class="bg-gradient-light">
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th class="text-center small">Normal A/C</th>
                                        <th class="text-center small">4WD A/C</th>
                                        <th class="text-center small">Toyota/Hyundai A/C</th>
                                        <th class="text-center small">Vigo/Hilux 4×4 A/C</th>
                                        <th class="text-center small">Prado A/C</th>
                                        <th class="text-center small">Land Cruiser A/C</th>
                                        <th class="text-center small">Coaster (18-22) A/C</th>
                                        <th class="text-center small">Sutlej (30-35) A/C</th>
                                        <th class="text-center small">Mini Bus (25-30) A/C</th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="routesTbody">
                                    @php
                                        $routes = old(
                                            'routes',
                                            isset($financialProposal) ? $financialProposal->routes->toArray() : [],
                                        );
                                        $routeCount = count($routes);
                                    @endphp

                                    @if ($routeCount > 0)
                                        @foreach ($routes as $index => $route)
                                            <tr class="route-row" data-index="{{ $index }}">
                                                <td class="text-center align-middle">{{ $index + 1 }}</td>
                                                <td>
                                                    <input type="text" name="routes[{{ $index }}][from_location]"
                                                        class="form-control form-control-sm"
                                                        value="{{ $route['from_location'] ?? '' }}" required>
                                                </td>
                                                <td>
                                                    <input type="text" name="routes[{{ $index }}][to_location]"
                                                        class="form-control form-control-sm"
                                                        value="{{ $route['to_location'] ?? '' }}" required>
                                                </td>
                                                <td>
                                                    <input type="text" name="routes[{{ $index }}][district_name]"
                                                        class="form-control form-control-sm"
                                                        value="{{ $route['district_name'] ?? '' }}">
                                                </td>

                                                <!-- Vehicle rate fields -->
                                                <td>
                                                    <input type="number" step="0.01" min="0"
                                                        name="routes[{{ $index }}][mahendra_scorpio_normal_ac]"
                                                        class="form-control form-control-sm rate-input text-right"
                                                        value="{{ $route['mahendra_scorpio_normal_ac'] ?? '' }}"
                                                        placeholder="0.00">
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" min="0"
                                                        name="routes[{{ $index }}][mahendra_scorpio_4wd_ac]"
                                                        class="form-control form-control-sm rate-input text-right"
                                                        value="{{ $route['mahendra_scorpio_4wd_ac'] ?? '' }}"
                                                        placeholder="0.00">
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" min="0"
                                                        name="routes[{{ $index }}][car_toyota_hyundai_ac]"
                                                        class="form-control form-control-sm rate-input text-right"
                                                        value="{{ $route['car_toyota_hyundai_ac'] ?? '' }}"
                                                        placeholder="0.00">
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" min="0"
                                                        name="routes[{{ $index }}][toyota_vigo_hilux_4x4_ac]"
                                                        class="form-control form-control-sm rate-input text-right"
                                                        value="{{ $route['toyota_vigo_hilux_4x4_ac'] ?? '' }}"
                                                        placeholder="0.00">
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" min="0"
                                                        name="routes[{{ $index }}][toyota_land_cruiser_prado_ac]"
                                                        class="form-control form-control-sm rate-input text-right"
                                                        value="{{ $route['toyota_land_cruiser_prado_ac'] ?? '' }}"
                                                        placeholder="0.00">
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" min="0"
                                                        name="routes[{{ $index }}][toyota_land_cruiser_ac]"
                                                        class="form-control form-control-sm rate-input text-right"
                                                        value="{{ $route['toyota_land_cruiser_ac'] ?? '' }}"
                                                        placeholder="0.00">
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" min="0"
                                                        name="routes[{{ $index }}][coaster_18_22_ac]"
                                                        class="form-control form-control-sm rate-input text-right"
                                                        value="{{ $route['coaster_18_22_ac'] ?? '' }}"
                                                        placeholder="0.00">
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" min="0"
                                                        name="routes[{{ $index }}][sutlej_tourist_coach_30_35_ac]"
                                                        class="form-control form-control-sm rate-input text-right"
                                                        value="{{ $route['sutlej_tourist_coach_30_35_ac'] ?? '' }}"
                                                        placeholder="0.00">
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" min="0"
                                                        name="routes[{{ $index }}][minibus_tourist_25_30_ac]"
                                                        class="form-control form-control-sm rate-input text-right"
                                                        value="{{ $route['minibus_tourist_25_30_ac'] ?? '' }}"
                                                        placeholder="0.00">
                                                </td>

                                                <td>
                                                    <input type="number" step="0.01" min="0"
                                                        name="routes[{{ $index }}][rate_per_km]"
                                                        class="form-control form-control-sm rate-input text-right font-weight-bold bg-light"
                                                        value="{{ $route['rate_per_km'] ?? '' }}" placeholder="0.00">
                                                </td>
                                                <td>
                                                    <input type="text" name="routes[{{ $index }}][remarks]"
                                                        class="form-control form-control-sm"
                                                        value="{{ $route['remarks'] ?? '' }}">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <button type="button" class="btn btn-sm btn-danger delete-route-btn">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <!-- Default empty row -->
                                        <tr class="route-row" data-index="0">
                                            <td class="text-center align-middle">1</td>
                                            <td>
                                                <input type="text" name="routes[0][from_location]"
                                                    class="form-control form-control-sm" required>
                                            </td>
                                            <td>
                                                <input type="text" name="routes[0][to_location]"
                                                    class="form-control form-control-sm" required>
                                            </td>
                                            <td>
                                                <input type="text" name="routes[0][district_name]"
                                                    class="form-control form-control-sm">
                                            </td>

                                            <!-- Default vehicle rate fields -->
                                            <td>
                                                <input type="number" step="0.01" min="0"
                                                    name="routes[0][mahendra_scorpio_normal_ac]"
                                                    class="form-control form-control-sm rate-input text-right"
                                                    placeholder="0.00">
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" min="0"
                                                    name="routes[0][mahendra_scorpio_4wd_ac]"
                                                    class="form-control form-control-sm rate-input text-right"
                                                    placeholder="0.00">
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" min="0"
                                                    name="routes[0][car_toyota_hyundai_ac]"
                                                    class="form-control form-control-sm rate-input text-right"
                                                    placeholder="0.00">
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" min="0"
                                                    name="routes[0][toyota_vigo_hilux_4x4_ac]"
                                                    class="form-control form-control-sm rate-input text-right"
                                                    placeholder="0.00">
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" min="0"
                                                    name="routes[0][toyota_land_cruiser_prado_ac]"
                                                    class="form-control form-control-sm rate-input text-right"
                                                    placeholder="0.00">
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" min="0"
                                                    name="routes[0][toyota_land_cruiser_ac]"
                                                    class="form-control form-control-sm rate-input text-right"
                                                    placeholder="0.00">
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" min="0"
                                                    name="routes[0][coaster_18_22_ac]"
                                                    class="form-control form-control-sm rate-input text-right"
                                                    placeholder="0.00">
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" min="0"
                                                    name="routes[0][sutlej_tourist_coach_30_35_ac]"
                                                    class="form-control form-control-sm rate-input text-right"
                                                    placeholder="0.00">
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" min="0"
                                                    name="routes[0][minibus_tourist_25_30_ac]"
                                                    class="form-control form-control-sm rate-input text-right"
                                                    placeholder="0.00">
                                            </td>

                                            <td>
                                                <input type="number" step="0.01" min="0"
                                                    name="routes[0][rate_per_km]"
                                                    class="form-control form-control-sm rate-input text-right font-weight-bold bg-light"
                                                    placeholder="0.00">
                                            </td>
                                            <td>
                                                <input type="text" name="routes[0][remarks]"
                                                    class="form-control form-control-sm">
                                            </td>
                                            <td class="text-center align-middle">
                                                <button type="button" class="btn btn-sm btn-danger delete-route-btn"
                                                    disabled>
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <div class="card-footer bg-light small">
                            <strong>Note:</strong> Rates are **per KM**, inclusive of fuel, driver & taxes. Vehicles must be
                            post-2015 models. Attach separate sheet for extra categories if needed.
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="card card-outline card-warning">
                        <div class="card-header bg-warning">
                            <h3 class="card-title"><i class="fas fa-file-contract mr-2"></i> Terms & Conditions</h3>
                        </div>
                        <div class="card-body">
                            <ul class="pl-4 mb-3">
                                <li>Rates are **inclusive of all taxes**, fuel & driver.</li>
                                <li>Client provides **driver accommodation** during field visits.</li>
                                <li>DCA bears **no responsibility** for driver expenses (food, overtime, etc.).</li>
                                <li>All vehicles **post-2015 models** only.</li>
                                <li>Quote **separate rates** if prices vary by region/model.</li>
                            </ul>

                            <div class="form-group">
                                <label>Additional Terms / Special Conditions / Notes</label>
                                <textarea class="form-control" name="notes" rows="4"
                                    placeholder="e.g. Night halt charges, minimum KM per day, seasonal surcharges...">{{ old('notes', isset($financialProposal) ? $financialProposal->notes : '') }}</textarea>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="card-footer text-right">
                    <button type="submit"
                        class="btn {{ isset($financialProposal) ? 'btn-warning' : 'btn-primary' }} btn-lg px-5">
                        <i class="fas {{ isset($financialProposal) ? 'fa-save' : 'fa-check-circle' }} mr-2"></i>
                        {{ isset($financialProposal) ? 'Update' : 'Submit' }} Proposal
                    </button>
                    <a href="{{ route('financial-proposals.index') }}" class="btn btn-secondary btn-lg ml-3">
                        <i class="fas fa-times mr-2"></i> Cancel
                    </a>
                    @if (isset($financialProposal))
                        <a href="{{ route('financial-proposals.show', $financialProposal) }}"
                            class="btn btn-info btn-lg ml-2">
                            <i class="fas fa-eye mr-2"></i> View
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
@endsection

@push('css')
    <style>
        .rate-input {
            min-width: 85px;
            max-width: 110px;
        }

        .table th,
        .table td {
            vertical-align: middle;
            font-size: 0.9rem;
        }

        .sticky-top {
            top: 0;
            z-index: 10;
        }

        .text-nowrap {
            white-space: nowrap;
        }

        .bg-gradient-light {
            background: linear-gradient(to bottom, #f8f9fa, #e9ecef);
        }

        .is-invalid {
            border-color: #dc3545 !important;
        }
    </style>
@endpush

@push('js')
    <script>
        $(document).ready(function() {
            let routeIndex = {{ $routeCount }};

            function updateDeleteButtons() {
                const rows = $('.route-row').length;
                $('.delete-route-btn')
                    .prop('disabled', rows <= 1)
                    .toggleClass('btn-danger', rows > 1)
                    .toggleClass('btn-secondary', rows <= 1);
            }

            function reindexRows() {
                $('.route-row').each(function(idx) {
                    const $row = $(this);
                    $row.attr('data-index', idx);
                    $row.find('td:first').text(idx + 1);

                    $row.find('input, textarea').each(function() {
                        let name = $(this).attr('name');
                        if (name && name.includes('routes[')) {
                            $(this).attr('name', name.replace(/routes\[\d+\]/, `routes[${idx}]`));
                        }
                    });
                });
            }

            $('#addRouteBtn').click(function() {
                const newRowHtml = `
                <tr class="route-row" data-index="${routeIndex}">
                    <td class="text-center align-middle">${routeIndex + 1}</td>
                    <td><input type="text" name="routes[${routeIndex}][from_location]" class="form-control form-control-sm" required autofocus></td>
                    <td><input type="text" name="routes[${routeIndex}][to_location]"   class="form-control form-control-sm" required></td>
                    <td><input type="text" name="routes[${routeIndex}][district_name]"  class="form-control form-control-sm"></td>

                    <td><input type="number" step="0.01" min="0" name="routes[${routeIndex}][mahendra_scorpio_normal_ac]"   class="form-control form-control-sm rate-input text-right" placeholder="0.00"></td>
                    <td><input type="number" step="0.01" min="0" name="routes[${routeIndex}][mahendra_scorpio_4wd_ac]"        class="form-control form-control-sm rate-input text-right" placeholder="0.00"></td>
                    <td><input type="number" step="0.01" min="0" name="routes[${routeIndex}][car_toyota_hyundai_ac]"           class="form-control form-control-sm rate-input text-right" placeholder="0.00"></td>
                    <td><input type="number" step="0.01" min="0" name="routes[${routeIndex}][toyota_vigo_hilux_4x4_ac]"        class="form-control form-control-sm rate-input text-right" placeholder="0.00"></td>
                    <td><input type="number" step="0.01" min="0" name="routes[${routeIndex}][toyota_land_cruiser_prado_ac]"      class="form-control form-control-sm rate-input text-right" placeholder="0.00"></td>
                    <td><input type="number" step="0.01" min="0" name="routes[${routeIndex}][toyota_land_cruiser_ac]"            class="form-control form-control-sm rate-input text-right" placeholder="0.00"></td>
                    <td><input type="number" step="0.01" min="0" name="routes[${routeIndex}][coaster_18_22_ac]"                  class="form-control form-control-sm rate-input text-right" placeholder="0.00"></td>
                    <td><input type="number" step="0.01" min="0" name="routes[${routeIndex}][sutlej_tourist_coach_30_35_ac]"     class="form-control form-control-sm rate-input text-right" placeholder="0.00"></td>
                    <td><input type="number" step="0.01" min="0" name="routes[${routeIndex}][minibus_tourist_25_30_ac]"           class="form-control form-control-sm rate-input text-right" placeholder="0.00"></td>

                    <td><input type="number" step="0.01" min="0" name="routes[${routeIndex}][rate_per_km]" class="form-control form-control-sm rate-input text-right font-weight-bold bg-light" placeholder="0.00"></td>
                    <td><input type="text" name="routes[${routeIndex}][remarks]" class="form-control form-control-sm"></td>
                    <td class="text-center align-middle">
                        <button type="button" class="btn btn-sm btn-danger delete-route-btn">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>`;

                $('#routesTbody').append(newRowHtml);
                routeIndex++;
                updateDeleteButtons();
            });

            $(document).on('click', '.delete-route-btn', function() {
                if ($('.route-row').length > 1) {
                    if (confirm('Remove this route?')) {
                        $(this).closest('tr').remove();
                        reindexRows();
                        updateDeleteButtons();
                    }
                }
            });

            // Basic client-side required field check
            $('#financialProposalForm').on('submit', function(e) {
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
                    alert('Please fill all required fields (marked with *).');
                    $('html, body').animate({
                        scrollTop: $('.is-invalid').first().offset().top - 100
                    }, 300);
                }
            });

            // Format rates with 2 decimal places
            $(document).on('blur', '.rate-input', function() {
                let val = $(this).val();
                if (val) $(this).val(parseFloat(val).toFixed(2));
            });

            updateDeleteButtons();
        });
    </script>
@endpush
