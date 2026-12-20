@extends('site.layouts.app')

@section('title', 'Our Process')
@section('meta_description', 'A structured approach from understanding your requirements to delivering quality products on time.')

@section('content')

    @include('site.partials.page-header', [
        'eyebrow' => 'Our Process',
        'eyebrowIcon' => 'bx bx-git-repo-forked',
        'title' => 'How We Source For You',
        'subtitle' => 'A structured approach from understanding your requirements to delivering quality products on time.',
        'trail' => ['Process' => null],
    ])

    <section class="bh-section pt-5">
        <div class="container bh-container">
            <div class="bh-timeline mx-auto" style="max-width: 980px;">
                @forelse ($processes as $index => $process)
                    <div class="bh-timeline-item" data-bh-animate data-bh-delay="{{ $index * 90 }}">
                        <span class="bh-timeline-node"><i class="{{ $process->icon }}"></i></span>
                        <div class="bh-timeline-card">
                            <h5 class="text-white mb-2">{{ $process->title }}</h5>
                            <p class="bh-text-muted mb-0">{{ $process->description }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 bh-text-muted">No process steps available yet.</div>
                @endforelse
            </div>
        </div>
    </section>

@endsection
