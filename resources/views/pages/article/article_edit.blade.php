@extends('layout.layout_dashboard')

@section('content')

    <div class="article-wrap">

        {{-- Header --}}
        <div class="article-header">
            <h4>Edit Artikel</h4>
            <span class="breadcrumb-hint">Artikel / Edit</span>
        </div>

        {{-- Error --}}
        @if ($errors->any())
            <div class="f-alert">
                <strong>Terjadi kesalahan!</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">

                {{-- LEFT --}}
                <div>

                    {{-- Identitas --}}
                    <div class="f-card">
                        <div class="f-card-label">Identitas</div>

                        <div class="f-field">
                            <label class="f-label">Judul Artikel</label>
                            <input type="text" id="title" name="title" class="f-input"
                                value="{{ old('title', $article->title) }}" required>
                        </div>

                        <div class="f-field">
                            <label class="f-label">Slug (URL)</label>
                            <input type="text" id="slug" name="slug" class="f-input"
                                value="{{ old('slug', $article->slug) }}" readonly>
                            <p class="input-hint">✦ Otomatis dibuat dari judul</p>
                        </div>
                    </div>

                    {{-- Excerpt --}}
                    <div class="f-card">
                        <div class="f-card-label">Ringkasan</div>
                        <div class="f-field">
                            <label class="f-label">Excerpt</label>
                            <textarea name="excerpt" rows="3" class="f-input">{{ old('excerpt', $article->excerpt) }}</textarea>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="f-card">
                        <div class="f-card-label">Konten</div>
                        <div class="f-field">
                            <label class="f-label">Isi Artikel</label>
                            <textarea id="content" name="content" class="f-input" required>{{ old('content', $article->content) }}</textarea>
                        </div>
                    </div>

                </div>

                {{-- RIGHT --}}
                <div>

                    {{-- Thumbnail --}}
                    <div class="f-card">
                        <div class="f-card-label">Thumbnail</div>

                        <div class="thumb-upload" id="thumbWrap">
                            <input type="file" name="thumbnail" accept="image/*" onchange="previewImage(event)">

                            {{-- Preview Lama / Baru --}}
                            @if ($article->thumbnail)
                                <img id="preview" src="{{ asset('storage/' . $article->thumbnail) }}"
                                    style="display:block;">
                                <div class="thumb-placeholder" id="thumbPlaceholder" style="display:none;">
                                    <span class="thumb-icon">🖼</span>
                                </div>
                            @else
                                <img id="preview" src="" style="display:none;">
                                <div class="thumb-placeholder" id="thumbPlaceholder">
                                    <span class="thumb-icon">🖼</span>
                                    Klik atau seret gambar ke sini
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Publish --}}
                    <div class="f-card">
                        <div class="f-card-label">Pengaturan</div>

                        <div class="toggle-row">
                            <div class="toggle-info">
                                <div class="toggle-title">Publikasikan</div>
                                <div class="toggle-desc">Artikel langsung tampil</div>
                            </div>

                            <label class="switch">
                                <input type="checkbox" name="is_published"
                                    {{ old('is_published', $article->is_published) ? 'checked' : '' }}>
                                <span class="switch-slider"></span>
                            </label>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="f-card">
                        <button type="submit" class="btn-save">Update Artikel</button>
                        <a href="{{ route('articles.index') }}" class="btn-cancel">
                            Batal, kembali ke daftar
                        </a>
                    </div>

                </div>

            </div>
        </form>

    </div>
@endsection


@section('scripts')
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

    <script>
        // CKEDITOR
        CKEDITOR.replace('content', {
            toolbar: [
                ['Bold', 'Italic', 'Underline', '-', 'NumberedList', 'BulletedList', '-', 'Link', 'Unlink'],
                ['Format', '-', 'Undo', 'Redo']
            ],
            removePlugins: 'elementspath',
            resize_enabled: false,
            height: 320
        });

        // AUTO SLUG (update kalau title diubah)
        document.getElementById('title').addEventListener('input', function() {
            document.getElementById('slug').value = this.value
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .trim()
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        });

        // PREVIEW IMAGE
        function previewImage(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('preview');
                const placeholder = document.getElementById('thumbPlaceholder');

                img.src = e.target.result;
                img.style.display = 'block';

                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            };
            reader.readAsDataURL(file);
        }
    </script>
@endsection
