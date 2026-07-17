<div class="faq-card p-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h6 class="mb-1">{{ $faq['question'] }}</h6>
            <p class="text-muted small mb-0">Jawaban singkat untuk pertanyaan umum.</p>
        </div>
        <span class="badge bg-primary bg-opacity-10 text-primary">#{{ $index + 1 }}</span>
    </div>
    <p class="text-muted mb-0">{{ $faq['answer'] }}</p>
</div>
