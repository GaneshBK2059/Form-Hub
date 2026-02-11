@extends('adminlte::page')

@section('title', 'Price Schedules')

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">
                    <i class="fas fa-file-invoice-dollar mr-2"></i>
                    Price Schedules
                </h1>
            </div>
            <div class="col-sm-6">
                <div class="float-right">
                    <a href="{{ route('price-schedules.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-2"></i> New Price Schedule
                    </a>
                </div>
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

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">All Price Schedules</h3>
                <div class="card-tools">
                    <form action="{{ route('price-schedules.index') }}" method="GET" class="input-group input-group-sm"
                        style="width: 250px;">
                        <input type="text" name="search" class="form-control float-right" placeholder="Search..."
                            value="{{ request('search') }}">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-default">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th>Ref. No.</th>
                                <th>Bidder Name</th>
                                <th>Organization</th>
                                <th class="text-center">Items</th>
                                <th class="text-right">Total Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($schedules as $schedule)
                                <tr>
                                    <td>
                                        <strong>{{ $schedule->reference_no }}</strong>
                                        @if ($schedule->invitation_no)
                                            <br><small class="text-muted">{{ $schedule->invitation_no }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $schedule->bidder_name }}</td>
                                    <td>{{ $schedule->organization ?? 'N/A' }}</td>
                                    <td class="text-center">{{ $schedule->items_count }}</td>
                                    <td class="text-right font-weight-bold">
                                        NRs {{ number_format($schedule->grand_total, 2) }}
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $schedule->status_color }}">
                                            {{ strtoupper($schedule->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $schedule->created_at->format('M d, Y') }}</td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="{{ route('price-schedules.show', $schedule) }}"
                                                class="btn btn-sm btn-info" data-toggle="tooltip" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('price-schedules.edit', $schedule) }}"
                                                class="btn btn-sm btn-warning" data-toggle="tooltip" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('price-schedules.duplicate', $schedule) }}"
                                                class="btn btn-sm btn-secondary" data-toggle="tooltip" title="Duplicate">
                                                <i class="fas fa-copy"></i>
                                            </a>
                                            <form action="{{ route('price-schedules.destroy', $schedule) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" data-toggle="tooltip"
                                                    title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-3"></i>
                                        <p class="mb-0">No price schedules found.</p>
                                        <p class="small">Click "New Price Schedule" to create one.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($schedules->hasPages())
                <div class="card-footer">
                    <div class="float-right">
                        {{ $schedules->links() }}
                    </div>
                    <div class="float-left">
                        <p class="mb-0 text-muted">
                            Showing {{ $schedules->firstItem() }} to {{ $schedules->lastItem() }} of
                            {{ $schedules->total() }} entries
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('css')
    <style>
        .table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
            border-top: none;
        }

        .table td {
            vertical-align: middle;
        }

        .btn-group .btn {
            margin-right: 2px;
            border-radius: .25rem;
        }

        .btn-group .btn:last-child {
            margin-right: 0;
        }

        .badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
    </style>
@endpush

@push('js')
    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();

            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        });
    </script>
@endpush
