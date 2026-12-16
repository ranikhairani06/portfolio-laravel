@extends('layouts.app')

@section('content')

<div class="projects-page">
    <div class="pd-shell">

        <div class="pd-topbar">
            <a href="{{ route('projects.index') }}" class="pd-back">
                ← Kembali ke Projects
            </a>

            @if (auth()->user()?->role === 'admin')
                <div class="pd-admin-actions">
                    <a href="{{ route('projects.edit', $project->id) }}" class="btn-primary pd-btn-sm">
                        Edit Project
                    </a>

                    <form
                        action="{{ route('projects.destroy', $project->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus project ini?');"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="pd-btn-danger-sm">
                            Hapus Project
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div class="pd-card">
            <p class="projects-label">PROJECT DETAIL</p>
            <h1 class="pd-title">{{ $project->title }}</h1>

            @if ($project->category || $project->project_date || $project->project_url || $project->repository_url)
                <div class="pd-meta">
                    @if ($project->category)
                        <span class="pd-badge">{{ $project->category->name }}</span>
                    @endif

                    @if ($project->project_date)
                        <span class="pd-meta-text">{{ \Carbon\Carbon::parse($project->project_date)->format('d M Y') }}</span>
                    @endif

                    @if ($project->project_url)
                        <a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer" class="pd-link">
                            Lihat Demo ↗
                        </a>
                    @endif

                    @if ($project->repository_url)
                        <a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer" class="pd-link">
                            GitHub ↗
                        </a>
                    @endif
                </div>
            @endif

            @if ($project->thumbnail)
                <div class="pd-thumbnail">
                    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="Thumbnail {{ $project->title }}">
                </div>
            @else
                <div class="pd-thumbnail-empty">
                    Tanpa gambar
                </div>
            @endif

            <div class="pd-section">
                <h2>Deskripsi</h2>
                <p>{{ $project->description }}</p>
            </div>

            @if ($project->skills->isNotEmpty() || $project->technologies->isNotEmpty())
                <div class="pd-section">
                    <h2>Teknologi &amp; Skill</h2>
                    <div class="pd-tags">
                        @foreach ($project->skills as $skill)
                            <span class="pd-tag">{{ $skill->name }}</span>
                        @endforeach
                        @foreach ($project->technologies as $tech)
                            <span class="pd-tag">{{ $tech->name }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="pd-card">
            <div class="pd-gallery-header">
                <h2>Gallery Foto</h2>
                <span class="pd-badge">{{ $project->images->count() }} Foto</span>
            </div>

            @if ($project->images->isNotEmpty())
                <div class="pd-gallery-grid">
                    @foreach ($project->images as $image)
                        <figure class="pd-gallery-item">
                            <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->caption ?? $project->title }}">
                            @if ($image->caption)
                                <figcaption>{{ $image->caption }}</figcaption>
                            @endif
                        </figure>
                    @endforeach
                </div>
            @else
                <p class="pd-gallery-empty">Belum ada foto gallery.</p>
            @endif
        </div>

    </div>
</div>

@endsection
