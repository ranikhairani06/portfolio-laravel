@extends('layouts.app')
@section('title', 'About')
@section('content')

<section class="page">

    <div class="page-header">
        <h1>About <span class="gradient-text">Me</span></h1>

        <p>
            Sedikit cerita tentang saya.
        </p>
    </div>


    <div class="about-grid">

        <div class="profile-card">

            <div class="profile-icon">
                👩🏻‍💻
            </div>

            <h2>Nikmah Putri Khairani</h2>

            <p>
                Student & Web Development Enthusiast
            </p>

        </div>


        <div class="about-card">

            <h2>Hello! 👋</h2>

            <p>
                Saya adalah seseorang yang sedang belajar
                mengenai pengembangan website dan teknologi informasi.
            </p>

            <p>
                Saat ini saya sedang mempelajari bagaimana membuat
                website menggunakan Laravel, PHP, Blade, HTML, CSS,
                dan berbagai teknologi web lainnya.
            </p>

            <p>
                Website portfolio ini dibuat sebagai bagian dari
                proses pembelajaran saya dalam memahami Laravel
                dan Blade Templating.
            </p>

        </div>

    </div>

</section>

{{-- Bagian Pengalaman dari cache portfolio.experiences --}}
<section class="page">

    <div class="page-header">
        <h1>My <span class="gradient-text">Pengalaman</span></h1>
        <p>
            Pengalaman organisasi, proyek, dan kegiatan yang pernah saya jalani.
        </p>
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
            <p>Belum ada pengalaman yang ditambahkan.</p>
        </div>
    @endif

</section>

@endsection