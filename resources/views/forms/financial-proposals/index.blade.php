@extends('adminlte::page')

@section('title', 'Financial Proposals')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title">
                            <i class="fas fa-file-invoice-dollar mr-2"></i>
                            Financial Proposals (Pickup & Drop Basis)
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('financial-proposals.create') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-plus"></i> New Proposal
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
                                        <th>Company Name</th>
                                        <th>Routes Count</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($proposals as $proposal)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $proposal->date->format('Y-m-d') }}</td>
                                            <td>{{ $proposal->company_name ?? 'N/A' }}</td>
                                            <td>{{ $proposal->routes_count }}</td>
                                            <td>{{ $proposal->created_at->format('Y-m-d H:i') }}</td>
                                            <td>
                                                <a href="{{ route('financial-proposals.show', $proposal) }}"
                                                    class="btn btn-sm btn-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('financial-proposals.edit', $proposal) }}"
                                                    class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('financial-proposals.destroy', $proposal) }}"
                                                    method="POST" style="display: inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                        onclick="return confirm('Delete this proposal?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">
                                                No financial proposals found.
                                                <a href="{{ route('financial-proposals.create') }}">Create one now</a>.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $proposals->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
