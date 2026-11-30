@extends('layouts.app')
@section('title', 'Home')
@section('content')

<section class="hero">

    <div class="hero-content">

        <span class="hero-badge">
            👋 Welcome to my portfolio
        </span>

        <h1>
            Halo, Saya <br>
            <span class="gradient-text">Rani</span>
        </h1>

        <p>
            Saya sedang belajar web development dan membangun
            berbagai project menggunakan Laravel, PHP, dan teknologi web lainnya.
        </p>

        <div class="hero-buttons">

            <a href="{{ route('projects.index') }}">
            Lihat Project →
            </a>

            <a href="{{ route('about') }}" class="btn-secondary">
                Tentang Saya
            </a>

        </div>

    </div>

</section>

{{-- Bagian Project Unggulan dari cache portfolio.featured --}}
<section class="page">

    <div class="page-header">
        <h1>Project <span class="gradient-text">Unggulan</span></h1>
        <p>Beberapa project pilihan terbaik.</p>
    </div>

    @if ($featured->isNotEmpty())
        <div class="project-grid">
            @foreach ($featured as $project)
                <div class="project-card">
                    <div class="project-content">
                        @if ($project->category)
                            <span class="hero-badge">{{ $project->category?->name }}</span>
                        @endif

                        <h2>{{ $project->title }}</h2>

                        <p>{{ $project->short_description ?: $project->description }}</p>

                        <div class="project-actions">
                            <a href="{{ route('projects.show', $project->slug) }}" class="project-button">
                                Lihat Detail →
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-project">
            <p>Belum ada project unggulan.</p>
        </div>
    @endif

</section>

{{-- Bagian Skills dari cache portfolio.skills --}}
<section class="page">

    <div class="page-header">
        <h1>My <span class="gradient-text">Skills</span></h1>
        <p>Keahlian yang saya pelajari dan gunakan.</p>
    </div>

    @if ($skills->isNotEmpty())
        <div class="hero-buttons">
            @foreach ($skills as $skill)
                <span class="hero-badge">{{ $skill->name }}</span>
            @endforeach
        </div>
    @else
        <div class="empty-project">
            <p>Belum ada skill yang ditambahkan.</p>
        </div>
    @endif

</section>

@endsection