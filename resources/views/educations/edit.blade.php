@extends('layouts.app')

@section('content')

<div class="container" style="max-width: 650px; margin: 55px auto; padding: 0 20px;">

    <div style="background: white; padding: 35px; border-radius: 16px; border: 1px solid #f5dce9;">

        <h1 style="color: #354052; margin-bottom: 10px;">Edit Pendidikan</h1>
        <p style="color: #718096; margin-bottom: 30px;">Perbarui riwayat pendidikan yang tampil di halaman Education.</p>

        <form action="{{ route('educations.update', $education) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 20px;">
                <label for="label" style="display: block; margin-bottom: 8px; font-weight: 600;">Label</label>
                <input
                    type="text"
                    name="label"
                    id="label"
                    value="{{ old('label', $education->label) }}"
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
                    value="{{ old('level', $education->level) }}"
                    required
                    maxlength="100"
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
                    value="{{ old('institution', $education->institution) }}"
                    required
                    maxlength="150"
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
                    value="{{ old('period', $education->period) }}"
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
                >{{ old('description', $education->description) }}</textarea>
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
                    value="{{ old('sort_order', $education->sort_order) }}"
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
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>

</div>

@endsection
