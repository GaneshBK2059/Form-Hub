@extends('adminlte::page')

@section('title', 'Vehicle Hire Quotations')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h3 class="card-title">
                            <i class="fas fa-car"></i> Vehicle Hire Quotations
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('vehicle-hires.create') }}" class="btn btn-light btn-sm">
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
                                    @forelse($vehicleHires as $hire)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $hire->date->format('Y-m-d') }}</td>
                                            <td>
                                                @if ($hire->districts_to_cover)
                                                    {{ implode(', ', $hire->districts_to_cover) }}
                                                @else
                                                    <span class="text-muted">Not specified</span>
                                                @endif
                                            </td>
                                            <td>{{ $hire->items_count ?? $hire->items->count() }}</td>
                                            <td>{{ number_format($hire->subtotal, 2) }}</td>
                                            <td class="font-weight-bold">{{ number_format($hire->grand_total, 2) }}</td>
                                            <td>{{ $hire->created_at->format('Y-m-d H:i') }}</td>
                                            <td>
                                                <a href="{{ route('vehicle-hires.show', $hire) }}"
                                                    class="btn btn-sm btn-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('vehicle-hires.edit', $hire) }}"
                                                    class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('vehicle-hires.destroy', $hire) }}" method="POST"
                                                    style="display: inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                        onclick="return confirm('Are you sure?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">
                                                No vehicle hire quotations found.
                                                <a href="{{ route('vehicle-hires.create') }}">Create one now</a>.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $vehicleHires->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
