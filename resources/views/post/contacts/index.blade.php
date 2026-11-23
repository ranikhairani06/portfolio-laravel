@extends('layouts.app')

@section('content')
    <main class="admin-contacts-page">
        <header class="admin-contacts-header">
            <div>
                <p class="projects-label">ADMIN MESSAGES</p>
                <h1>Pesan Contact</h1>
                <p>Daftar pesan yang dikirim melalui formulir Contact.</p>
            </div>

            <a href="{{ route('projects.dashboard') }}" class="dashboard-link">
                Kembali ke Dashboard
            </a>
        </header>

        @if ($contacts->count() > 0)
            <div class="admin-contact-list">
                @foreach ($contacts as $contact)
                    <article class="admin-contact-card">
                        <div class="admin-contact-card-header">
                            <div>
                                <h2>{{ $contact->name }}</h2>
                                <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                            </div>

                            <span class="admin-contact-status {{ $contact->is_read ? 'is-read' : 'is-unread' }}">
                                {{ $contact->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                            </span>
                        </div>

                        <p class="admin-contact-subject">
                            {{ $contact->subject ?: 'Tanpa subjek' }}
                        </p>

                        <div class="admin-contact-card-footer">
                            <time datetime="{{ $contact->created_at->toIso8601String() }}">
                                {{ $contact->created_at->format('d M Y, H:i') }}
                            </time>

                            <a href="{{ route('post.contacts.show', $contact) }}" class="project-button">
                                Buka Pesan
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="admin-contacts-pagination">
                {{ $contacts->links() }}
            </div>
        @else
            <div class="admin-contact-empty">
                <h2>Belum ada pesan</h2>
                <p>Pesan yang dikirim melalui Contact akan muncul di sini.</p>
            </div>
        @endif
    </main>
@endsection
