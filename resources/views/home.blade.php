@extends('layouts.app')
@section('title', 'Home')
@section('content')

<div class="home-page">

<section class="hero">
    <div class="hero-content">
        <span class="hero-eyebrow">PORTOFOLIO</span>

        <h1>Halo, Selamat Datang</h1>

        <p>
            Web developer yang fokus membangun aplikasi web menggunakan Laravel, PHP, dan teknologi modern.
        </p>

        <div class="hero-buttons">
            <a href="{{ route('projects.index') }}" class="btn-primary">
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
        <span class="page-eyebrow">PILIHAN</span>
        <h1>Project Unggulan</h1>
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
            <h3>Belum ada project unggulan</h3>
            <p>Project pilihan akan tampil di sini.</p>
        </div>
    @endif
</section>

{{-- Bagian Skills dari cache portfolio.skills --}}
<section class="page">
    <div class="page-header">
        <span class="page-eyebrow">KEAHLIAN</span>
        <h1>Skills</h1>
    </div>

    @if ($skills->isNotEmpty())
        <div class="skill-tags">
            @foreach ($skills as $skill)
                <span class="skill-tag">{{ $skill->name }}</span>
            @endforeach
        </div>
    @else
        <div class="empty-project">
            <p>Belum ada skill yang ditambahkan.</p>
        </div>
    @endif
</section>

</div>

@endsection
