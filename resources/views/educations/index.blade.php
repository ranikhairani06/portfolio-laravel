@extends('layouts.app')

@section('content')

<div class="container" style="max-width: 900px; margin: 55px auto; padding: 0 20px;">

    <div style="background: white; padding: 35px; border-radius: 16px; border: 1px solid #f5dce9;">

        <div style="display: flex; justify-content: space-between; align-items: center; gap: 15px; margin-bottom: 24px; flex-wrap: wrap;">
            <div>
                <h1 style="color: #354052; margin: 0 0 6px 0;">Kelola Pendidikan</h1>
                <p style="color: #718096; margin: 0;">Daftar riwayat pendidikan yang tampil di halaman Education.</p>
            </div>

            <div style="display: flex; align-items: center; gap: 12px;">
                <a href="{{ route('projects.dashboard') }}" style="color: #718096; text-decoration: none; font-weight: 600;">
                    ← Dashboard
                </a>

                <a
                    href="{{ route('educations.create') }}"
                    style="padding: 10px 18px; border-radius: 8px; background: #d14b8f; color: white; text-decoration: none; font-weight: 600;"
                >
                    + Tambah Pendidikan
                </a>
            </div>
        </div>

        @if (session('success'))
            <div style="background: #e8f8ee; color: #21834b; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        @forelse ($educations as $education)
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; padding: 18px 0; border-bottom: 1px solid #f5e8ef;">
                <div>
                    <small style="color: #e94b91; font-weight: 600;">{{ $education->label }}</small>
                    <div>
                        <strong style="color: #354052; font-size: 16px;">{{ $education->level }}</strong>
                    </div>
                    <p style="color: #718096; margin: 4px 0;">
                        {{ $education->institution }}
                        @if ($education->period)
                            · {{ $education->period }}
                        @endif
                    </p>
                    @if ($education->description)
                        <p style="color: #8993a3; font-size: 14px; margin: 4px 0 0 0;">
                            {{ $education->description }}
                        </p>
                    @endif
                    <small style="color: #9ca3af;">Urutan: {{ $education->sort_order }}</small>
                </div>

                <div style="display: flex; align-items: center; gap: 12px; white-space: nowrap;">
                    <a
                        href="{{ route('educations.edit', $education) }}"
                        style="color: #e94b91; font-weight: 600; text-decoration: none;"
                    >
                        Edit
                    </a>

                    <form
                        action="{{ route('educations.destroy', $education) }}"
                        method="POST"
                        onsubmit="return confirm('Hapus riwayat pendidikan ini?');"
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
                Belum ada riwayat pendidikan yang ditambahkan.
            </p>
        @endforelse

    </div>

</div>

@endsection
