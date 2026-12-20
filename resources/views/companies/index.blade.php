@extends('layouts.dashboard')

@section('title', 'Companies')

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Website /</span> Companies
    </h4>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">All Companies</h5>

            <a href="{{ route('companies.create') }}" class="btn btn-primary">
                <i class="bx bx-plus"></i> Create Company
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Banner</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Products &amp; Services</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($companies as $company)
                        <tr>
                            <td style="width: 80px;">
                                @if ($company->banner)
                                    <img src="{{ asset('storage/' . $company->banner) }}" alt="" class="rounded" style="width: 56px; height: 56px; object-fit: cover;" />
                                @else
                                    <div class="rounded bg-label-secondary d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                                        <i class="bx bx-image text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>{{ $company->name }}</td>
                            <td class="text-muted">{{ $company->email }}</td>
                            <td class="text-muted">{{ $company->contact }}</td>
                            <td>
                                @foreach (array_slice($company->product_and_services ?? [], 0, 3) as $item)
                                    <span class="badge bg-label-primary me-1">{{ $item }}</span>
                                @endforeach
                                @if (count($company->product_and_services ?? []) > 3)
                                    <span class="text-muted small">+{{ count($company->product_and_services) - 3 }} more</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('companies.edit', $company) }}" class="btn btn-sm btn-icon">
                                    <i class="bx bx-edit-alt"></i>
                                </a>
                                <form action="{{ route('companies.destroy', $company) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this company?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-icon text-danger">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No companies found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
