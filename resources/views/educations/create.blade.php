@extends('layouts.app')

@section('content')

<div class="container" style="max-width: 650px; margin: 55px auto; padding: 0 20px;">

    <div style="background: white; padding: 35px; border-radius: 16px; border: 1px solid #f5dce9;">

        <h1 style="color: #354052; margin-bottom: 10px;">Tambah Pendidikan</h1>
        <p style="color: #718096; margin-bottom: 30px;">Tambahkan riwayat pendidikan baru untuk halaman Education.</p>

        <form action="{{ route('educations.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 20px;">
                <label for="label" style="display: block; margin-bottom: 8px; font-weight: 600;">Label</label>
                <input
                    type="text"
                    name="label"
                    id="label"
                    value="{{ old('label', 'Education') }}"
                    required
                    maxlength="100"
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;"
                >
                @error('label')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="level" style="display: block; margin-bottom: 8px; font-weight: 600;">Jenjang / Jurusan</label>
                <input
                    type="text"
                    name="level"
                    id="level"
                    value="{{ old('level') }}"
                    required
                    maxlength="100"
                    placeholder="Contoh: Universitas"
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;"
                >
                @error('level')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="institution" style="display: block; margin-bottom: 8px; font-weight: 600;">Institusi</label>
                <input
                    type="text"
                    name="institution"
                    id="institution"
                    value="{{ old('institution') }}"
                    required
                    maxlength="150"
                    placeholder="Contoh: Universitas Gadjah Mada"
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;"
                >
                @error('institution')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="period" style="display: block; margin-bottom: 8px; font-weight: 600;">Periode</label>
                <input
                    type="text"
                    name="period"
                    id="period"
                    value="{{ old('period') }}"
                    maxlength="100"
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;"
                >
                @error('period')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="description" style="display: block; margin-bottom: 8px; font-weight: 600;">Deskripsi</label>
                <textarea
                    name="description"
                    id="description"
                    rows="4"
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;"
                >{{ old('description') }}</textarea>
                @error('description')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 25px;">
                <label for="sort_order" style="display: block; margin-bottom: 8px; font-weight: 600;">Urutan</label>
                <input
                    type="number"
                    name="sort_order"
                    id="sort_order"
                    value="{{ old('sort_order', 0) }}"
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;"
                >
                @error('sort_order')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px;">
                <a href="{{ route('educations.index') }}" style="padding: 12px 20px; color: #718096; text-decoration: none;">
                    Batal
                </a>

                <button
                    type="submit"
                    style="padding: 12px 22px; border: none; border-radius: 8px; background: #d14b8f; color: white; cursor: pointer;"
                >
                    Simpan
                </button>
            </div>
        </form>

    </div>

</div>

@endsection
