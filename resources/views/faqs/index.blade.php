@extends('layouts.dashboard')

@section('title', 'FAQs')

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Website /</span> FAQs
    </h4>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">All FAQs</h5>

            <a href="{{ route('faqs.create') }}" class="btn btn-primary">
                <i class="bx bx-plus"></i> Create FAQ
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Question</th>
                        <th>Answer</th>
                        <th>Position</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($faqs as $faq)
                        <tr>
                            <td>{{ \Illuminate\Support\Str::limit($faq->question, 80) }}</td>
                            <td class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($faq->answer), 80) }}</td>
                            <td><span class="badge bg-label-secondary">{{ $faq->position ?? '—' }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('faqs.edit', $faq) }}" class="btn btn-sm btn-icon">
                                    <i class="bx bx-edit-alt"></i>
                                </a>
                                <form action="{{ route('faqs.destroy', $faq) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this FAQ?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-icon text-danger">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No FAQs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
