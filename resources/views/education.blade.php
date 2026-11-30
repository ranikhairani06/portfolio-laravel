@extends('layouts.app')
@section('title', 'Education')
@section('content')

<section class="page">

    <div class="page-header">

        <h1>
            My <span class="gradient-text">Education</span>
        </h1>

        <p>
            Perjalanan pendidikan saya.
        </p>

    </div>


    {{-- Timeline riwayat pendidikan dari cache portfolio.educations --}}
    <div class="timeline">

        @foreach ($educations as $education)
            <div class="timeline-item">

                <div class="timeline-dot"></div>

                <div class="timeline-card">

                    <span>{{ $education->label }}</span>

                    <h2>{{ $education->level }}</h2>

                    <p>
                        {{ $education->institution }}
                    </p>

                </div>

            </div>
        @endforeach

    </div>

</section>

@endsection