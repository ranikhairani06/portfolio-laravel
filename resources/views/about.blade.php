@extends('layouts.app')
@section('title', 'About')
@section('content')

<section class="page">
    <div class="page-header">
        <span class="page-eyebrow">TENTANG</span>
        <h1>Tentang Saya</h1>
    </div>

    <div class="about-grid">
        <div class="profile-card">
            <div class="profile-icon">
                👩🏻‍💻
            </div>

            <h2>Nikmah Putri Khairani</h2>
            <p>Web Developer &amp; Student</p>
        </div>

        <div class="about-card">
            <h2>Halo!</h2>

            <p>
                Saya Rani, fokus belajar dan membangun aplikasi web menggunakan Laravel, PHP, HTML, dan CSS.
            </p>

            <p>
                Website ini berisi kumpulan project, pengalaman, dan perjalanan belajar saya di dunia web development.
            </p>
        </div>
    </div>
</section>

{{-- Bagian Pengalaman dari cache portfolio.experiences --}}
<section class="page">
    <div class="page-header">
        <span class="page-eyebrow">PENGALAMAN</span>
        <h1>Pengalaman</h1>
    </div>

    @if ($experiences->isNotEmpty())
        <div class="timeline">
            @foreach ($experiences as $experience)
                <div class="timeline-item">
                    <div class="timeline-dot"></div>

                    <div class="timeline-card">
                        @if ($experience->period)
                            <span>{{ $experience->period }}</span>
                        @endif

                        <h2>{{ $experience->title }}</h2>

                        <p>{{ $experience->organization }}</p>

                        @if ($experience->description)
                            <p>{{ $experience->description }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-project">
            <h3>Belum ada pengalaman</h3>
            <p>Riwayat pengalaman akan tampil di sini.</p>
        </div>
    @endif
</section>

@endsection
