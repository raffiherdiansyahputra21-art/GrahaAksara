@extends('layouts.app')

@section('title', 'Katalog - Graha Aksara')

@section('content')
    <div class="page-head">
        <div>
            <h1>Katalog Perpustakaan</h1>
            <p>Telusuri koleksi Graha Aksara dan cek ketersediaan eksemplar.</p>
        </div>
        @if(session('user_id'))
            <a class="btn" href="{{ route('dashboard') }}">Dashboard</a>
        @endif
    </div>

    <div class="grid metrics">
        <div class="metric">
            <span>Total Buku</span>
            <strong>{{ number_format($stats['books']) }}</strong>
        </div>
        <div class="metric">
            <span>Eksemplar</span>
            <strong>{{ number_format($stats['copies']) }}</strong>
        </div>
        <div class="metric">
            <span>Tersedia</span>
            <strong>{{ number_format($stats['available']) }}</strong>
        </div>
        <div class="metric">
            <span>Anggota Aktif</span>
            <strong>{{ number_format($stats['members']) }}</strong>
        </div>
    </div>

    <div class="panel" style="margin-top: 18px;">
        <form class="toolbar" method="GET" action="{{ route('catalog') }}">
            <div class="filters" style="flex: 1;">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul, ringkasan, atau kata kunci">
                <button class="btn" type="submit">Cari</button>
                @if($search !== '')
                    <a class="btn secondary" href="{{ route('catalog') }}">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="book-grid">
        @forelse($books as $book)
            <article class="book-card">
                <div class="cover">
                    @if($book->cover_image_path)
                        <img src="{{ str_starts_with($book->cover_image_path, '/') ? $book->cover_image_path : '/'.$book->cover_image_path }}" alt="{{ $book->title }}">
                    @else
                        <span>{{ $book->title }}</span>
                    @endif
                </div>
                <div class="book-body">
                    <h3>{{ $book->title }}</h3>
                    <p class="muted" style="margin: 0 0 8px;">
                        {{ $authors->get($book->id, collect())->pluck('name')->join(', ') ?: 'Penulis belum dicatat' }}
                    </p>
                    <p style="margin: 0 0 10px;">
                        <span class="status {{ $book->available_count > 0 ? 'good' : 'warn' }}">
                            {{ $book->available_count }} tersedia
                        </span>
                    </p>
                    <p class="muted" style="margin: 0;">{{ \Illuminate\Support\Str::limit($book->description ?: $book->publisher_name, 90) }}</p>
                </div>
            </article>
        @empty
            <div class="panel" style="grid-column: 1 / -1;">
                <p class="muted" style="margin: 0;">Tidak ada buku yang cocok.</p>
            </div>
        @endforelse
    </div>

    <div class="pagination">
        {{ $books->links() }}
    </div>
@endsection
