@extends('adminlte::page')

@section('title', 'Printing Estimate Details')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h3 class="card-title">
                            <i class="fas fa-eye mr-2"></i>
                            Chhapakhana Estimate Details
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('printing-estimates.edit', $printingEstimate) }}" class="btn btn-light btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Basic Information -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <h6><strong>Date:</strong></h6>
                                <p>{{ $printingEstimate->date->format('Y-m-d') }}</p>
                            </div>
                            <div class="col-md-4">
                                <h6><strong>Warehouse:</strong></h6>
                                <p>{{ $printingEstimate->warehouse ?? 'Not specified' }}</p>
                            </div>
                            <div class="col-md-5">
                                <h6><strong>Name Works:</strong></h6>
                                <p>{{ $printingEstimate->name_works }}</p>
                            </div>
                        </div>

                        @if ($printingEstimate->remarks)
                            <div class="alert alert-info mb-4">
                                <h6><strong>Remarks:</strong></h6>
                                <p class="mb-0">{{ $printingEstimate->remarks }}</p>
                            </div>
                        @endif

                        <!-- Items Table -->
                        <div class="table-responsive mb-4">
                            <h5 class="mb-3"><strong>Printing Items</strong></h5>
                            <table class="table table-bordered table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Description</th>
                                        <th>Unit</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-right">Rate in Rs</th>
                                        <th class="text-right">Rate in Amount</th>
                                        <th class="text-right">Total Amount</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($printingEstimate->items as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $item->description }}</td>
                                            <td>{{ $item->unit }}</td>
                                            <td class="text-center">{{ number_format($item->quantity, 2) }}</td>
                                            <td class="text-right">{{ number_format($item->rate_in_rs, 2) }}</td>
                                            <td class="text-right">{{ number_format($item->rate_in_amount, 2) }}</td>
                                            <td class="text-right font-weight-bold">
                                                {{ number_format($item->total_amount, 2) }}</td>
                                            <td>{{ $item->remarks ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="thead-light">
                                    <tr>
                                        <th colspan="6" class="text-right">Subtotal:</th>
                                        <th class="text-right">{{ number_format($printingEstimate->subtotal, 2) }}</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- Financial Summary -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card card-success mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Additional Charges</h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td><strong>VAT (13%):</strong></td>
                                                <td class="text-right">
                                                    {{ number_format($printingEstimate->vat_amount, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Delivery Charge:</strong></td>
                                                <td class="text-right">
                                                    {{ number_format($printingEstimate->delivery_charge, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Service Charge:</strong></td>
                                                <td class="text-right">
                                                    {{ number_format($printingEstimate->service_charge, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Graphic Design:</strong></td>
                                                <td class="text-right">
                                                    {{ number_format($printingEstimate->graphic_design, 2) }}</td>
                                            </tr>
                                            <tr class="border-top">
                                                <td><strong>Total Additions:</strong></td>
                                                <td class="text-right text-success font-weight-bold">
                                                    {{ number_format($printingEstimate->vat_amount + $printingEstimate->delivery_charge + $printingEstimate->service_charge + $printingEstimate->graphic_design, 2) }}
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card card-danger mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Discounts</h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td><strong>Government Discount:</strong></td>
                                                <td class="text-right">
                                                    {{ number_format($printingEstimate->government_discount, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Agency Discount:</strong></td>
                                                <td class="text-right">
                                                    {{ number_format($printingEstimate->agency_discount, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Cash Discount:</strong></td>
                                                <td class="text-right">
                                                    {{ number_format($printingEstimate->cash_discount, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Special Discount:</strong></td>
                                                <td class="text-right">
                                                    {{ number_format($printingEstimate->special_discount, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Premium Discount:</strong></td>
                                                <td class="text-right">
                                                    {{ number_format($printingEstimate->premium_discount, 2) }}</td>
                                            </tr>
                                            <tr class="border-top">
                                                <td><strong>Total Deductions:</strong></td>
                                                <td class="text-right text-danger font-weight-bold">
                                                    {{ number_format($printingEstimate->government_discount + $printingEstimate->agency_discount + $printingEstimate->cash_discount + $printingEstimate->special_discount + $printingEstimate->premium_discount, 2) }}
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Grand Total -->
                        <div class="card card-primary">
                            <div class="card-header bg-gradient-primary text-white">
                                <h5 class="card-title mb-0">Final Summary</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <td>
                                            <h5 class="mb-0"><strong>Subtotal:</strong></h5>
                                        </td>
                                        <td class="text-right">
                                            <h5 class="mb-0">{{ number_format($printingEstimate->subtotal, 2) }}</h5>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h5 class="mb-0"><strong>Total Additions:</strong></h5>
                                        </td>
                                        <td class="text-right text-success">
                                            <h5 class="mb-0">+
                                                {{ number_format($printingEstimate->vat_amount + $printingEstimate->delivery_charge + $printingEstimate->service_charge + $printingEstimate->graphic_design, 2) }}
                                            </h5>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h5 class="mb-0"><strong>Total Deductions:</strong></h5>
                                        </td>
                                        <td class="text-right text-danger">
                                            <h5 class="mb-0">-
                                                {{ number_format($printingEstimate->government_discount + $printingEstimate->agency_discount + $printingEstimate->cash_discount + $printingEstimate->special_discount + $printingEstimate->premium_discount, 2) }}
                                            </h5>
                                        </td>
                                    </tr>
                                    <tr class="border-top">
                                        <td>
                                            <h4 class="mb-0"><strong>GRAND TOTAL:</strong></h4>
                                        </td>
                                        <td class="text-right">
                                            <h3 class="mb-0 font-weight-bold text-primary">
                                                {{ number_format($printingEstimate->grand_total, 2) }}</h3>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                    </div>
                    <div class="card-footer">
                        <a href="{{ route('printing-estimates.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-2"></i> Back to List
                        </a>
                        <a href="{{ route('printing-estimates.edit', $printingEstimate) }}"
                            class="btn btn-warning float-right">
                            <i class="fas fa-edit mr-2"></i> Edit Estimate
                        </a>
                        <a href="javascript:window.print()" class="btn btn-info float-right mr-2">
                            <i class="fas fa-print mr-2"></i> Print
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <style>
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }

        .table th {
            font-weight: 600;
        }

        .text-right {
            text-align: right !important;
        }

        h5,
        h6 {
            color: #333;
        }
    </style>
@endpush
