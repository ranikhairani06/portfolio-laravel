@extends('layouts.app')

@section('content')

@if (session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif

<div class="projects-page">

    <div class="projects-header">
        <p class="projects-label">MY WORK</p>
        <h1>My Projects</h1>
        <p class="projects-description">
            Beberapa project yang pernah saya kerjakan selama belajar
            web development dan pengembangan aplikasi.
        </p>
    </div>

    <form action="{{ route('projects.index') }}" method="GET" class="project-search-form">

    {{-- Pencarian --}}
    <input
        type="text"
        name="search"
        placeholder="Cari judul project..."
        value="{{ request('search') }}"
    >

    {{-- Filter kategori --}}
    <select name="category">
        <option value="">Semua kategori</option>

        @foreach ($categories as $categoryItem)
            <option
                value="{{ $categoryItem->slug }}"
                {{ request('category') === $categoryItem->slug ? 'selected' : '' }}
            >
                {{ $categoryItem->name }}
            </option>
        @endforeach
    </select>

    {{-- Filter technology --}}
    <select name="technology">
        <option value="">Semua Technology</option>

        @foreach ($technologies as $tech)
            <option value="{{ $tech->slug }}"
                {{ request('technology') == $tech->slug ? 'selected' : '' }}>
                {{ $tech->name }}
            </option>
        @endforeach
    </select>

    @if ($isAdmin)
        {{-- Filter status --}}
        <select name="status">
            <option value="">Semua Status</option>

            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                Draft
            </option>

            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>
                Published
            </option>
        </select>
    @endif

    {{-- Sorting --}}
    <select name="sort">
        <option value="terbaru" {{ request('sort', 'terbaru') === 'terbaru' ? 'selected' : '' }}>
            Terbaru
        </option>
        <option value="terlama" {{ request('sort') === 'terlama' ? 'selected' : '' }}>
            Terlama
        </option>
        <option value="tanggal" {{ request('sort') == 'tanggal' ? 'selected' : '' }}>
            Tanggal Project
        </option>
        <option value="az" {{ request('sort') === 'az' ? 'selected' : '' }}>
            A-Z
        </option>
    </select>

    {{-- Jumlah data --}}
    <select name="per_page">
        <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>5 data</option>
        <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10 data</option>
        <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25 data</option>
    </select>

    <button type="submit">Cari</button>

    @if (request()->hasAny(['search', 'category', 'technology', 'status', 'sort', 'per_page']))
        <a href="{{ route('projects.index') }}" class="search-reset">
            Reset
        </a>
    @endif

</form>

<p>
    {{ $projects->total() }} hasil ditemukan
</p>

    @if(count($projects))

        <div class="project-grid">

            @foreach($projects as $project)

                <div class="project-card">

                    <div class="project-number">
                        {{ $projects->firstItem() + $loop->index }}
                    </div>

                    {{-- Thumbnail Project --}}
                    <div class="project-thumbnail">
                        @if ($project->thumbnail)
                            <img
                                src="{{ asset('storage/' . $project->thumbnail) }}"
                                alt="Thumbnail {{ $project->title }}"
                            >
                        @else
                            <div class="thumbnail-placeholder">
                                Belum ada thumbnail
                            </div>
                        @endif
                    </div>

                    <div class="project-content">

                        <h2>{{ $project->title }}</h2>

                        <p>
                            {{ $project->description }}
                        </p>

                        {{-- Tombol Detail --}}
                        <div class="project-actions">
                        @if (
                            $project->status === 'published'
                            || (auth()->check() && auth()->user()->role === 'admin')
                        )
                            <a href="{{ route('projects.show', $project->slug) }}"
                            class="project-button">
                                Lihat Detail →
                            </a>
                        @endif

                        {{-- Tombol Edit khusus Admin --}}
                        @if (auth()->check() && auth()->user()->role === 'admin')
                            <a href="{{ route('projects.edit', $project->id) }}"
                            class="project-button">
                                Edit Project ✏️
                            </a>
                        @endif

                    </div>
                    </div>

                </div>

            @endforeach

        </div>

        <div class="pagination-meta" aria-label="Informasi halaman">
            <span>Halaman: {{ $projects->currentPage() }}</span>
            <span>Jumlah Data: {{ $projects->total() }}</span>
            <span>Data Per Halaman: {{ $projects->perPage() }}</span>
        </div>

        @if ($projects->lastPage() > 1)
            @php
                $startPage = max(1, min($projects->currentPage() - 1, $projects->lastPage() - 3));
                $endPage = min($projects->lastPage(), $startPage + 3);
            @endphp

            <nav class="projects-pagination" aria-label="Navigasi project">

                @if ($projects->onFirstPage())
                    <span class="pager-text is-disabled" aria-disabled="true">« Previous</span>
                @else
                    <a class="pager-text" href="{{ $projects->previousPageUrl() }}">« Previous</a>
                @endif

                @if ($projects->hasMorePages())
                    <a class="pager-text" href="{{ $projects->nextPageUrl() }}">Next »</a>
                @else
                    <span class="pager-text is-disabled" aria-disabled="true">Next »</span>
                @endif

                <span class="pager-summary">
                    <span>Showing</span>
                    <span class="pager-count">{{ $projects->firstItem() }}</span>
                    <span>to</span>
                    <span class="pager-count">{{ $projects->lastItem() }}</span>
                    <span>of</span>
                    <span class="pager-count">{{ $projects->total() }}</span>
                    <span>results</span>
                </span>

                <span class="pager-pages" aria-label="Nomor halaman">

                    @if ($projects->onFirstPage())
                        <span class="page-control is-disabled" aria-disabled="true" aria-label="Halaman sebelumnya">‹</span>
                    @else
                        <a class="page-control" href="{{ $projects->previousPageUrl() }}" aria-label="Halaman sebelumnya">‹</a>
                    @endif

                    @for ($page = $startPage; $page <= $endPage; $page++)
                        @if ($page === $projects->currentPage())
                            <span class="page-number is-current" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="page-number" href="{{ $projects->url($page) }}">{{ $page }}</a>
                        @endif
                    @endfor

                    @if ($projects->hasMorePages())
                        <a class="page-control" href="{{ $projects->nextPageUrl() }}" aria-label="Halaman berikutnya">›</a>
                    @else
                        <span class="page-control is-disabled" aria-disabled="true" aria-label="Halaman berikutnya">›</span>
                    @endif

                </span>
            </nav>
        @endif

        @endif

    @if ($isAdmin)
        <div class="add-project">
            <a href="{{ route('projects.create') }}" class="btn-primary">
                + Tambah Project
            </a>

            <a href="{{ route('projects.trash') }}" class="btn-primary">
                🗑 Trash
            </a>
        </div>

    @endif

    @if (! count($projects))
        <div class="empty-project">
            <p>Belum ada project.</p>
        </div>
    @endif

</div>

@endsection
