@extends('layouts.app')

@section('content')

<div class="container" style="max-width: 900px; margin: 55px auto; padding: 0 20px;">

    <div style="background: white; padding: 22px; border-radius: 6px; border: 1px solid #d5e0d1;">

        <div style="display: flex; justify-content: space-between; align-items: center; gap: 15px; margin-bottom: 24px; flex-wrap: wrap;">
            <div>
                <h1 style="color: #354052; margin: 0 0 6px 0;">Kelola Pengalaman</h1>
                <p style="color: #718096; margin: 0;">Daftar pengalaman yang tampil di halaman About.</p>
            </div>

            <div style="display: flex; align-items: center; gap: 12px;">
                <a href="{{ route('projects.dashboard') }}" style="color: #718096; text-decoration: none; font-weight: 600;">
                    ← Dashboard
                </a>

                <a
                    href="{{ route('experiences.create') }}"
                    style="padding: 10px 18px; border-radius: 6px; background: #4a6741; color: white; text-decoration: none; font-weight: 600;"
                >
                    + Tambah Pengalaman
                </a>
            </div>
        </div>

        @if (session('success'))
            <div data-flash-message style="background: #e6efe3; color: #3b5334; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        @forelse ($experiences as $experience)
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; padding: 18px 0; border-bottom: 1px solid #e2eae0;">
                <div>
                    <strong style="color: #354052; font-size: 16px;">{{ $experience->title }}</strong>
                    <p style="color: #718096; margin: 4px 0;">
                        {{ $experience->organization }}
                        @if ($experience->period)
                            · {{ $experience->period }}
                        @endif
                    </p>
                    @if ($experience->description)
                        <p style="color: #8993a3; font-size: 14px; margin: 4px 0 0 0;">
                            {{ $experience->description }}
                        </p>
                    @endif
                    <small style="color: #9ca3af;">Urutan: {{ $experience->sort_order }}</small>
                </div>

                <div style="display: flex; align-items: center; gap: 12px; white-space: nowrap;">
                    <a
                        href="{{ route('experiences.edit', $experience) }}"
                        style="color: #4a6741; font-weight: 600; text-decoration: none;"
                    >
                        Edit
                    </a>

                    <form
                        action="{{ route('experiences.destroy', $experience) }}"
                        method="POST"
                        onsubmit="return confirm('Hapus pengalaman ini?');"
                    >
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            style="background: none; border: none; color: #dc2626; font-weight: 600; cursor: pointer; padding: 0;"
                        >
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p style="color: #8993a3; padding: 16px 0; margin: 0;">
                Belum ada pengalaman yang ditambahkan.
            </p>
        @endforelse

    </div>

</div>

@endsection
