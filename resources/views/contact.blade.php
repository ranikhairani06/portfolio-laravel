@extends('layouts.app')

@section('content')
<div class="contact-page">
    <div class="contact-container">

        <div class="contact-header">
            <span class="contact-label">GET IN TOUCH</span>
            <h1>Contact Me</h1>
            <p>
                Punya pertanyaan atau ingin bekerja sama?
                Kirim pesan melalui formulir berikut.
            </p>
        </div>

        <div class="contact-card">

            @if (session('success'))
                <div class="contact-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="contact-errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf

                <div class="contact-field">
                    <label for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                </div>

                <div class="contact-field">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required
                    >
                </div>

                <div class="contact-field">
                    <label for="subject">Subjek</label>
                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        value="{{ old('subject') }}"
                        placeholder="Apa yang ingin dibicarakan?"
                    >
                </div>

                <div class="contact-field">
                    <label for="message">Pesan</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="5"
                        placeholder="Tuliskan pesanmu di sini..."
                        required
                    >{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="contact-submit">
                    Kirim Pesan
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
