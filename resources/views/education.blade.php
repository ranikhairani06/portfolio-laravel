@extends('layouts.app')
@section('title', 'Education')
@section('content')

<section class="page">
    <div class="page-header">
        <span class="page-eyebrow">PENDIDIKAN</span>
        <h1>Pendidikan</h1>
    </div>

    {{-- Timeline riwayat pendidikan dari cache portfolio.educations --}}
    @if ($educations->isNotEmpty())
        <div class="timeline">
            @foreach ($educations as $education)
                <div class="timeline-item">
                    <div class="timeline-dot"></div>

                    <div class="timeline-card">
                        <span>{{ $education->label }}</span>
                        <h2>{{ $education->level }}</h2>
                        <p>{{ $education->institution }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-project">
            <h3>Belum ada data pendidikan</h3>
            <p>Riwayat pendidikan akan tampil di sini.</p>
        </div>
    @endif
</section>

@endsection
