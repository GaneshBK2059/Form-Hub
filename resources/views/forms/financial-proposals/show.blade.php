@extends('adminlte::page')

@section('title', 'View Financial Proposal')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h3 class="card-title">
                            <i class="fas fa-eye mr-2"></i>
                            Financial Proposal Details
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('financial-proposals.edit', $financialProposal) }}"
                                class="btn btn-light btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Basic Information -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <h6><strong>Date:</strong></h6>
                                <p>{{ $financialProposal->date->format('Y-m-d') }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6><strong>Company Name:</strong></h6>
                                <p>{{ $financialProposal->company_name ?? 'Not specified' }}</p>
                            </div>
                            <div class="col-md-3">
                                <h6><strong>Created:</strong></h6>
                                <p>{{ $financialProposal->created_at->format('Y-m-d H:i') }}</p>
                            </div>
                        </div>

                        @if ($financialProposal->notes)
                            <div class="alert alert-info mb-4">
                                <h6><strong>Additional Notes:</strong></h6>
                                <p class="mb-0">{{ $financialProposal->notes }}</p>
                            </div>
                        @endif

                        <!-- Routes Table -->
                        <div class="table-responsive mb-4">
                            <h5 class="mb-3"><strong>Vehicle Rates</strong></h5>
                            <table class="table table-bordered table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>From</th>
                                        <th>To</th>
                                        <th>District</th>
                                        <th>Mahendra Scorpio Normal</th>
                                        <th>Mahendra Scorpio 4WD</th>
                                        <th>Car (Toyota/Hyundai)</th>
                                        <th>Toyota Vigo/Hilux 4X4</th>
                                        <th>Toyota Land Cruiser Prado</th>
                                        <th>Toyota Land Cruiser</th>
                                        <th>Coaster (18-22)</th>
                                        <th>Sutlej Tourist Coach (30-35)</th>
                                        <th>Mini Bus (25-30)</th>
                                        <th>Rate per KM</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($financialProposal->routes as $index => $route)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $route->from_location }}</td>
                                            <td>{{ $route->to_location }}</td>
                                            <td>{{ $route->district_name ?? '-' }}</td>
                                            <td class="text-right">
                                                {{ number_format($route->mahendra_scorpio_normal_ac, 2) }}</td>
                                            <td class="text-right">{{ number_format($route->mahendra_scorpio_4wd_ac, 2) }}
                                            </td>
                                            <td class="text-right">{{ number_format($route->car_toyota_hyundai_ac, 2) }}
                                            </td>
                                            <td class="text-right">{{ number_format($route->toyota_vigo_hilux_4x4_ac, 2) }}
                                            </td>
                                            <td class="text-right">
                                                {{ number_format($route->toyota_land_cruiser_prado_ac, 2) }}</td>
                                            <td class="text-right">{{ number_format($route->toyota_land_cruiser_ac, 2) }}
                                            </td>
                                            <td class="text-right">{{ number_format($route->coaster_18_22_ac, 2) }}</td>
                                            <td class="text-right">
                                                {{ number_format($route->sutlej_tourist_coach_30_35_ac, 2) }}</td>
                                            <td class="text-right">{{ number_format($route->minibus_tourist_25_30_ac, 2) }}
                                            </td>
                                            <td class="text-right">{{ number_format($route->rate_per_km, 2) }}</td>
                                            <td>{{ $route->remarks ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Terms -->
                        @if ($financialProposal->terms)
                            <div class="card card-warning">
                                <div class="card-header">
                                    <h5 class="card-title mb-0"><i class="fas fa-file-contract mr-2"></i> Terms & Conditions
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <ol class="mb-0">
                                        @foreach ($financialProposal->terms as $term)
                                            <li>{{ $term }}</li>
                                        @endforeach
                                    </ol>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('financial-proposals.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-2"></i> Back to List
                        </a>
                        <a href="{{ route('financial-proposals.edit', $financialProposal) }}"
                            class="btn btn-warning float-right">
                            <i class="fas fa-edit mr-2"></i> Edit Proposal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
