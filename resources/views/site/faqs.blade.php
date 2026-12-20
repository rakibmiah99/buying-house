@extends('site.layouts.app')

@section('title', 'FAQs')
@section('meta_description', 'Answers to common questions about minimum order quantities, lead times, quality control, and shipping.')

@section('content')

    @include('site.partials.page-header', [
        'eyebrow' => 'FAQs',
        'eyebrowIcon' => 'bx bx-help-circle',
        'title' => 'Frequently Asked Questions',
        'subtitle' => 'Answers to the questions we get asked most often by buyers and partners.',
        'trail' => ['FAQs' => null],
    ])

    <section class="bh-section pt-5">
        <div class="container bh-container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="accordion bh-accordion" id="bhFaqAccordion">
                        @forelse ($faqs as $index => $faq)
                            <div class="accordion-item" data-bh-animate data-bh-delay="{{ $index * 60 }}">
                                <h2 class="accordion-header">
                                    <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#bhFaq{{ $faq->id }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                        {{ $faq->question }}
                                    </button>
                                </h2>
                                <div id="bhFaq{{ $faq->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#bhFaqAccordion">
                                    <div class="accordion-body bh-rich-text">
                                        {!! $faq->answer !!}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5 bh-text-muted">No FAQs available yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
