@extends('layouts.app')

@section('content')
    <main class="admin-contacts-page">
        <header class="admin-contacts-header">
            <div>
                <p class="projects-label">MESSAGE DETAIL</p>
                <h1>{{ $contact->subject ?: 'Tanpa subjek' }}</h1>
            </div>

            <a href="{{ route('post.contacts.index') }}" class="dashboard-link">
                Kembali ke Messages
            </a>
        </header>

        <article class="admin-contact-detail">
            <div class="admin-contact-card-header">
                <div>
                    <h2>{{ $contact->name }}</h2>
                    <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                </div>

                <span class="admin-contact-status is-read">Sudah Dibaca</span>
            </div>

            <time datetime="{{ $contact->created_at->toIso8601String() }}">
                {{ $contact->created_at->format('d M Y, H:i') }}
            </time>

            <div class="admin-contact-message">{{ $contact->message }}</div>
        </article>
    </main>
@endsection
