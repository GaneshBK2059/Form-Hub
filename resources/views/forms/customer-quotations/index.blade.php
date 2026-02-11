@extends('adminlte::page')

@section('title', 'Customer Quotations - Form 3')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title">
                            <i class="fas fa-file-invoice mr-2"></i>
                            GTT 2 - Customer Quotations
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('customer-quotations.create') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-plus"></i> New Quotation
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
                                        <th>Districts Covered</th>
                                        <th>Items Count</th>
                                        <th>Subtotal (NRs)</th>
                                        <th>Grand Total (NRs)</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($quotations as $quotation)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $quotation->date->format('Y-m-d') }}</td>
                                            <td>
                                                @if ($quotation->districts_to_cover)
                                                    {{ Str::limit($quotation->districts_to_cover, 30) }}
                                                @else
                                                    <span class="text-muted">Not specified</span>
                                                @endif
                                            </td>
                                            <td>{{ $quotation->items_count ?? 0 }}</td>
                                            <td>{{ number_format($quotation->subtotal, 2) }}</td>
                                            <td class="font-weight-bold">{{ number_format($quotation->grand_total, 2) }}
                                            </td>
                                            <td>{{ $quotation->created_at->format('Y-m-d H:i') }}</td>
                                            <td>
                                                <a href="{{ route('customer-quotations.show', $quotation) }}"
                                                    class="btn btn-sm btn-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('customer-quotations.edit', $quotation) }}"
                                                    class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('customer-quotations.destroy', $quotation) }}"
                                                    method="POST" style="display: inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                        onclick="return confirm('Delete this quotation?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">
                                                No customer quotations found.
                                                <a href="{{ route('customer-quotations.create') }}">Create one now</a>.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $quotations->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
