@extends('layouts.app')

@section('content')

<div class="projects-page">
    <div class="edit-project-shell">

        <div class="projects-header">
            <p class="projects-label">EDIT PROJECT</p>
            <h1>Edit Project</h1>
        </div>

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="form-errors">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- CARD 1: INFORMASI PROJECT --}}
        <div class="edit-project-card">
            <form
                id="project-edit-form"
                action="{{ route('projects.update', $project->id) }}"
                method="POST"
                enctype="multipart/form-data"
                class="edit-form"
            >
                @csrf
                @method('PUT')

                <div class="ef-group">
                    <label for="title">Judul Project</label>
                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title', $project->title) }}"
                        required
                    >
                </div>

                <div class="ef-row ef-row-3">
                    <div class="ef-group">
                        <label for="category_id">Kategori</label>
                        <select name="category_id" id="category_id">
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id', $project->category_id) == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="ef-group">
                        <label for="status">Status</label>
                        <select name="status" id="status">
                            <option value="draft" {{ old('status', $project->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $project->status) == 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                        @error('status')
                            <small class="ef-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="ef-group">
                        <label for="project_date">Tanggal Project</label>
                        <input
                            type="date"
                            name="project_date"
                            id="project_date"
                            value="{{ old('project_date', $project->project_date ? \Carbon\Carbon::parse($project->project_date)->format('Y-m-d') : '') }}"
                        >
                        @error('project_date')
                            <small class="ef-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="ef-group">
                    <label for="short_description">Deskripsi Singkat</label>
                    <textarea
                        name="short_description"
                        id="short_description"
                        rows="2"
                        placeholder="Ringkasan singkat project..."
                    >{{ old('short_description', $project->short_description) }}</textarea>
                    @error('short_description')
                        <small class="ef-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="ef-group">
                    <label for="description">Deskripsi Lengkap</label>
                    <textarea
                        name="description"
                        id="description"
                        rows="4"
                        required
                    >{{ old('description', $project->description) }}</textarea>
                </div>

                <div class="ef-row ef-row-2">
                    <div class="ef-group">
                        <label for="project_url">URL Project</label>
                        <input
                            type="url"
                            name="project_url"
                            id="project_url"
                            value="{{ old('project_url', $project->project_url) }}"
                            placeholder="https://contoh.com"
                        >
                        @error('project_url')
                            <small class="ef-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="ef-group">
                        <label for="repository_url">Repository URL (GitHub)</label>
                        <input
                            type="url"
                            name="repository_url"
                            id="repository_url"
                            value="{{ old('repository_url', $project->repository_url) }}"
                            placeholder="https://github.com/username/project"
                        >
                        @error('repository_url')
                            <small class="ef-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="ef-group">
                    <label class="ef-checkbox">
                        <input
                            type="checkbox"
                            name="is_featured"
                            value="1"
                            {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}
                        >
                        <span>Jadikan project unggulan (Featured)</span>
                    </label>
                    @error('is_featured')
                        <small class="ef-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="ef-group">
                    <label>Skill</label>
                    @php
                        $selectedSkills = old('skills', $project->skills->pluck('id')->toArray());
                    @endphp
                    <div class="ef-chips">
                        @foreach ($skills as $skill)
                            <label class="ef-chip">
                                <input
                                    type="checkbox"
                                    name="skills[]"
                                    value="{{ $skill->id }}"
                                    {{ in_array($skill->id, $selectedSkills) ? 'checked' : '' }}
                                >
                                <span>{{ $skill->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="ef-group">
                    <label>Technology</label>
                    @php
                        $selectedTechnologies = old('technologies', $project->technologies->pluck('id')->toArray());
                    @endphp
                    <div class="ef-chips">
                        @foreach ($technologies as $technology)
                            <label class="ef-chip">
                                <input
                                    type="checkbox"
                                    name="technologies[]"
                                    value="{{ $technology->id }}"
                                    {{ in_array($technology->id, $selectedTechnologies) ? 'checked' : '' }}
                                >
                                <span>{{ $technology->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="ef-group">
                    <label for="thumbnail">Thumbnail</label>
                    @if ($project->thumbnail)
                        <div class="ef-thumb-preview">
                            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="Thumbnail {{ $project->title }}">
                        </div>
                    @endif
                    <input
                        type="file"
                        name="thumbnail"
                        id="thumbnail"
                        accept="image/jpeg,image/png,image/webp"
                        class="ef-file-input"
                    >
                    <small class="ef-hint">JPG, PNG, atau WEBP. Maks 2 MB (min 400 × 300 px).</small>
                </div>

                <div class="ef-actions">
                    <a href="{{ route('projects.show', $project->slug) }}" class="btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn-primary">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        {{-- CARD 2: GALLERY PROJECT --}}
        <div class="edit-project-card ef-gallery-section">
            <div class="ef-gallery-header">
                <div>
                    <h2>Gallery Foto</h2>
                    <p>Kelola foto dokumentasi tambahan untuk project ini.</p>
                </div>
                <span class="ef-badge">{{ $project->images->count() }} Foto</span>
            </div>

            <form
                action="{{ route('projects.gallery.store', $project->id) }}"
                method="POST"
                enctype="multipart/form-data"
                class="ef-upload-bar"
            >
                @csrf

                <div class="ef-upload-controls">
                    <label for="gallery-images" class="btn-secondary">
                        <span id="gallery-file-text">Pilih Gambar</span>
                    </label>

                    <input
                        type="file"
                        name="images[]"
                        id="gallery-images"
                        accept="image/jpeg,image/png,image/webp"
                        multiple
                        required
                        hidden
                    >

                    <button type="submit" class="btn-primary">
                        Upload Gallery
                    </button>
                </div>

                <small class="ef-hint">JPG, PNG, WEBP • Maks 10 gambar • 4 MB per gambar</small>

                @error('images')
                    <small class="ef-error">{{ $message }}</small>
                @enderror
                @error('images.*')
                    <small class="ef-error">{{ $message }}</small>
                @enderror
            </form>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const input = document.getElementById('gallery-images');
                    const text = document.getElementById('gallery-file-text');

                    if (input && text) {
                        input.addEventListener('change', function () {
                            const total = this.files.length;
                            text.textContent = total > 0 ? total + ' gambar dipilih' : 'Pilih Gambar';
                        });
                    }
                });
            </script>

            @if ($project->images->isNotEmpty())
                <div class="ef-gallery-grid">
                    @foreach ($project->images as $image)
                        <div class="ef-gallery-item">
                            <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->caption ?? $project->title }}">

                            <form
                                action="{{ route('projects.gallery.update', [$project->id, $image->id]) }}"
                                method="POST"
                                class="ef-caption-form"
                            >
                                @csrf
                                @method('PUT')

                                <input
                                    type="text"
                                    name="caption"
                                    id="caption-{{ $image->id }}"
                                    value="{{ old('caption', $image->caption) }}"
                                    placeholder="Tulis caption..."
                                    maxlength="255"
                                >

                                <div class="ef-gallery-item-actions">
                                    <button type="submit" class="btn-primary ef-btn-xs">Simpan</button>
                                </div>
                            </form>

                            <form
                                action="{{ route('projects.gallery.destroy', [$project->id, $image->id]) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus gambar ini?');"
                                class="ef-delete-form"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ef-btn-danger-xs">Hapus</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="ef-gallery-empty">Belum ada foto gallery.</p>
            @endif
        </div>

    </div>
</div>

@endsection
