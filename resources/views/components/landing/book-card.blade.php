<div class="card h-100 card-ghost border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <span class="badge bg-primary bg-opacity-10 text-primary">Buku Baru</span>
            <span class="text-muted small text-uppercase">{{ ucfirst($book->status) }}</span>
        </div>
        <h5 class="card-title fw-bold">{{ $book->title }}</h5>
        <p class="text-muted mb-2">{{ $book->author }}</p>
        <p class="text-muted small mb-3">ISBN: {{ $book->isbn }}</p>
        <a href="{{ route('login') }}" class="stretched-link text-decoration-none text-primary">Lihat detail &raquo;</a>
    </div>
</div>
