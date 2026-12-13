{{-- Param: $faqId, $judul, $faqs = [[tanya, jawab], ...] --}}
<section class="section bg-white-gcs" style="border-top:1px solid var(--gcs-line)">
    <div class="gcs-container">
        <div class="row g-5">
            <div class="col-lg-4 reveal">
                <div class="eyebrow">FAQ</div>
                <h2 class="section-title">{{ $judul }}</h2>
            </div>
            <div class="col-lg-8 reveal d2">
                <div class="accordion gcs-faq" id="{{ $faqId }}">
                    @foreach ($faqs as $i => [$tanya, $jawab])
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $faqId }}-{{ $i }}">{{ $tanya }}</button>
                            </h3>
                            <div id="{{ $faqId }}-{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" data-bs-parent="#{{ $faqId }}">
                                <div class="accordion-body">{{ $jawab }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
