@extends('adminlte::page')

@section('title', 'Printing Estimates')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title">
                            <i class="fas fa-print mr-2"></i>
                            Chhapakhana Estimates (Quotations)
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('printing-estimates.create') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-plus"></i> New Estimate
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <i class="icon fas fa-check"></i> {{ session('success') }}
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Work Name</th>
                                        <th>Warehouse</th>
                                        <th>Items</th>
                                        <th>Subtotal (NRs)</th>
                                        <th>Grand Total (NRs)</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($estimates as $estimate)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $estimate->date->format('Y-m-d') }}</td>
                                            <td>{{ $estimate->name_works }}</td>
                                            <td>{{ $estimate->warehouse ?? 'N/A' }}</td>
                                            <td>{{ $estimate->items_count }}</td>
                                            <td>{{ number_format($estimate->subtotal, 2) }}</td>
                                            <td class="font-weight-bold">{{ number_format($estimate->grand_total, 2) }}</td>
                                            <td>{{ $estimate->created_at->format('Y-m-d H:i') }}</td>
                                            <td>
                                                <a href="{{ route('printing-estimates.show', $estimate) }}"
                                                    class="btn btn-sm btn-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('printing-estimates.edit', $estimate) }}"
                                                    class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('printing-estimates.destroy', $estimate) }}"
                                                    method="POST" style="display: inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                        onclick="return confirm('Delete this estimate?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted">
                                                No printing estimates found.
                                                <a href="{{ route('printing-estimates.create') }}">Create one now</a>.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $estimates->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
