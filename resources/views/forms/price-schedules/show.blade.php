@extends('adminlte::page')

@section('title', 'Price Schedule Details')

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">
                    <i class="fas fa-eye mr-2"></i>
                    Price Schedule Details
                </h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('price-schedules.index') }}">Price Schedules</a></li>
                    <li class="breadcrumb-item active">View #{{ $priceSchedule->reference_no }}</li>
                </ol>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-file-invoice-dollar mr-2"></i>
                            Price Schedule #{{ $priceSchedule->reference_no }}
                        </h3>
                        <div class="card-tools">
                            <span class="badge badge-{{ $priceSchedule->status_color ?? 'secondary' }} badge-lg">
                                {{ strtoupper($priceSchedule->status ?? 'DRAFT') }}
                            </span>
                            <span class="badge badge-info ml-2">
                                {{ $priceSchedule->created_at->format('M d, Y') }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body">
                        {{-- Header Information --}}
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="info-box bg-light">
                                    <span class="info-box-icon bg-primary">
                                        <i class="fas fa-user-tie"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Bidder</span>
                                        <span class="info-box-number">{{ $priceSchedule->bidder_name }}</span>
                                        <div class="info-box-desc">
                                            <small>{{ $priceSchedule->organization ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-box bg-light">
                                    <span class="info-box-icon bg-success">
                                        <i class="fas fa-file-signature"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Authorized By</span>
                                        <span class="info-box-number">{{ $priceSchedule->signed_by ?? 'N/A' }}</span>
                                        <div class="info-box-desc">
                                            <small>as {{ $priceSchedule->capacity ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Details --}}
                        <div class="row mb-4">
                            <div class="col-md-3 col-sm-6">
                                <div class="small-box bg-info">
                                    <div class="inner">
                                        <h3>{{ $priceSchedule->items_count ?? $priceSchedule->items->count() }}</h3>
                                        <p>Items</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-cubes"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-6">
                                <div class="small-box bg-success">
                                    <div class="inner">
                                        <h3>NRs {{ number_format($priceSchedule->total, 2) }}</h3>
                                        <p>Total</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-6">
                                <div class="small-box bg-warning">
                                    <div class="inner">
                                        <h3>NRs {{ number_format($priceSchedule->vat, 2) }}</h3>
                                        <p>VAT</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-percentage"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-6">
                                <div class="small-box bg-danger">
                                    <div class="inner">
                                        <h3>NRs {{ number_format($priceSchedule->grand_total, 2) }}</h3>
                                        <p>Grand Total</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Items Table --}}
                        <div class="card card-outline card-info">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-list-ol mr-2"></i>
                                    Price Schedule Items
                                </h3>
                            </div>

                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped mb-0">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th width="5%" class="text-center">#</th>
                                                <th width="35%">Item Description</th>
                                                <th width="15%">Country of Origin</th>
                                                <th width="10%" class="text-center">Quantity</th>
                                                <th width="15%" class="text-right">Unit Price (NRs)</th>
                                                <th width="15%" class="text-right">Total (NRs)</th>
                                                <th width="5%" class="text-center">Price in Words</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($priceSchedule->items as $item)
                                                <tr>
                                                    <td class="text-center">{{ $item->serial_no ?? $loop->iteration }}</td>
                                                    <td>{{ $item->item_description }}</td>
                                                    <td>{{ $item->country_of_origin ?? 'N/A' }}</td>
                                                    <td class="text-center">{{ number_format($item->quantity) }}</td>
                                                    <td class="text-right">{{ number_format($item->unit_price, 2) }}</td>
                                                    <td class="text-right font-weight-bold">
                                                        {{ number_format($item->total_price, 2) }}</td>
                                                    <td class="text-center">
                                                        @if ($item->price_in_words)
                                                            <i class="fas fa-file-word text-primary"
                                                                title="{{ $item->price_in_words }}"
                                                                data-toggle="tooltip"></i>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="bg-light">
                                            <tr>
                                                <td colspan="4" class="text-right font-weight-bold">Total:</td>
                                                <td colspan="3" class="text-right font-weight-bold">
                                                    NRs {{ number_format($priceSchedule->total, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-right font-weight-bold">VAT:</td>
                                                <td colspan="3" class="text-right font-weight-bold">
                                                    NRs {{ number_format($priceSchedule->vat, 2) }}</td>
                                            </tr>
                                            <tr class="bg-success text-white">
                                                <td colspan="4" class="text-right font-weight-bold">Grand Total:</td>
                                                <td colspan="3" class="text-right font-weight-bold">
                                                    NRs {{ number_format($priceSchedule->grand_total, 2) }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        {{-- Additional Information --}}
                        @if ($priceSchedule->notes || $priceSchedule->invitation_no)
                            <div class="row mt-4">
                                @if ($priceSchedule->invitation_no)
                                    <div class="col-md-6">
                                        <div class="card card-outline card-secondary">
                                            <div class="card-header">
                                                <h3 class="card-title">
                                                    <i class="fas fa-file-alt mr-2"></i>
                                                    Reference Information
                                                </h3>
                                            </div>
                                            <div class="card-body">
                                                <dl class="row">
                                                    <dt class="col-sm-4">Invitation No:</dt>
                                                    <dd class="col-sm-8">{{ $priceSchedule->invitation_no }}</dd>

                                                    <dt class="col-sm-4">Bid Date:</dt>
                                                    <dd class="col-sm-8">{{ $priceSchedule->bid_date->format('F d, Y') }}
                                                    </dd>

                                                    <dt class="col-sm-4">Submitted:</dt>
                                                    <dd class="col-sm-8">
                                                        {{ $priceSchedule->created_at->format('F d, Y h:i A') }}</dd>

                                                    <dt class="col-sm-4">Last Updated:</dt>
                                                    <dd class="col-sm-8">
                                                        {{ $priceSchedule->updated_at->format('F d, Y h:i A') }}</dd>
                                                </dl>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if ($priceSchedule->notes)
                                    <div class="col-md-6">
                                        <div class="card card-outline card-warning">
                                            <div class="card-header">
                                                <h3 class="card-title">
                                                    <i class="fas fa-sticky-note mr-2"></i>
                                                    Additional Notes
                                                </h3>
                                            </div>
                                            <div class="card-body">
                                                {!! nl2br(e($priceSchedule->notes)) !!}
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <div>
                                <a href="{{ route('price-schedules.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left mr-2"></i> Back to List
                                </a>
                            </div>

                            <div>
                                <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                                    <i class="fas fa-print mr-2"></i> Print
                                </button>

                                <a href="{{ route('price-schedules.edit', $priceSchedule) }}" class="btn btn-warning">
                                    <i class="fas fa-edit mr-2"></i> Edit
                                </a>

                                <a href="{{ route('price-schedules.duplicate', $priceSchedule) }}" class="btn btn-info">
                                    <i class="fas fa-copy mr-2"></i> Duplicate
                                </a>

                                <form action="{{ route('price-schedules.destroy', $priceSchedule) }}" method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this price schedule?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash mr-2"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <style>
        .badge-lg {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }

        .small-box {
            border-radius: 0.25rem;
            box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
            display: block;
            margin-bottom: 20px;
            position: relative;
        }

        .small-box>.inner {
            padding: 10px;
        }

        .small-box>.small-box-footer {
            background: rgba(0, 0, 0, .1);
            color: rgba(255, 255, 255, .8);
            display: block;
            padding: 3px 0;
            position: relative;
            text-align: center;
            text-decoration: none;
            z-index: 10;
        }

        .small-box h3 {
            font-size: 2.2rem;
            font-weight: bold;
            margin: 0 0 10px 0;
            white-space: nowrap;
            padding: 0;
        }

        .small-box p {
            font-size: 15px;
        }

        .small-box .icon {
            color: rgba(0, 0, 0, .15);
            z-index: 0;
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 70px;
            transition: all .3s linear;
        }

        .small-box:hover .icon {
            font-size: 75px;
        }

        .info-box {
            min-height: 100px;
            border-radius: .25rem;
            margin-bottom: 1rem;
        }

        .info-box-icon {
            border-radius: .25rem 0 0 .25rem;
            width: 90px;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }

        .info-box-content {
            padding: 15px;
        }

        .info-box-text {
            font-size: 16px;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 600;
        }

        .info-box-number {
            font-size: 28px;
            font-weight: bold;
            color: #343a40;
            margin-top: 5px;
        }

        .info-box-desc {
            margin-top: 5px;
            font-size: 14px;
            color: #6c757d;
        }

        .table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        .table td {
            font-size: 14px;
            vertical-align: middle;
        }

        dl.row dt {
            font-weight: 600;
            color: #495057;
        }

        dl.row dd {
            color: #6c757d;
        }

        @media print {

            .btn,
            .card-footer {
                display: none !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }

            .table {
                border: 1px solid #dee2e6 !important;
            }

            .table th,
            .table td {
                border: 1px solid #dee2e6 !important;
            }
        }
    </style>
@endpush

@push('js')
    <script>
        $(document).ready(function() {
            // Print button functionality
            $('.print-btn').click(function() {
                window.print();
            });

            // Tooltip initialization
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endpush
