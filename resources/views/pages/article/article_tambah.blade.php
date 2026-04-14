@extends('layout.layout_dashboard')

@section('content')


    <div class="article-wrap">

        {{-- Header --}}
        <div class="article-header">
            <h4>Tambah Artikel</h4>
            <span class="breadcrumb-hint">Artikel / Baru</span>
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

        <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">

                {{-- LEFT --}}
                <div>

                    {{-- Title & Slug --}}
                    <div class="f-card">
                        <div class="f-card-label">Identitas</div>

                        <div class="f-field">
                            <label class="f-label" for="title">Judul Artikel</label>
                            <input type="text" id="title" name="title" class="f-input"
                                placeholder="Tulis judul yang menarik..." value="{{ old('title') }}" required>
                        </div>

                        <div class="f-field">
                            <label class="f-label" for="slug">Slug (URL)</label>
                            <input type="text" id="slug" name="slug" class="f-input" readonly>
                            <p class="input-hint">✦ Otomatis dibuat dari judul</p>
                        </div>
                    </div>

                    {{-- Excerpt --}}
                    <div class="f-card">
                        <div class="f-card-label">Ringkasan</div>
                        <div class="f-field">
                            <label class="f-label" for="excerpt">Excerpt</label>
                            <textarea id="excerpt" name="excerpt" rows="3" class="f-input"
                                placeholder="Tulis ringkasan singkat artikel ini...">{{ old('excerpt') }}</textarea>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="f-card">
                        <div class="f-card-label">Konten</div>
                        <div class="f-field">
                            <label class="f-label">Isi Artikel</label>
                            <textarea id="content" name="content" class="f-input" required>{{ old('content') }}</textarea>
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
                            <img id="preview" src="" alt="" style="display:none;">
                            <div class="thumb-placeholder" id="thumbPlaceholder">
                                <span class="thumb-icon">🖼</span>
                                Klik atau seret gambar ke sini
                            </div>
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
                                <input type="checkbox" name="is_published">
                                <span class="switch-slider"></span>
                            </label>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="f-card">
                        <button type="submit" class="btn-save">Simpan Artikel</button>
                        <a href="{{ route('articles.index') }}" class="btn-cancel">Batal, kembali ke daftar</a>
                    </div>

                </div>

            </div>
        </form>
    </div>
@endsection


@section('scripts')
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('content', {
            toolbar: [
                ['Bold', 'Italic', 'Underline', '-', 'NumberedList', 'BulletedList', '-', 'Link', 'Unlink'],
                ['Format', '-', 'Undo', 'Redo']
            ],
            removePlugins: 'elementspath',
            resize_enabled: false,
            height: 320
        });

        // Auto Slug
        document.getElementById('title').addEventListener('input', function() {
            document.getElementById('slug').value = this.value
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .trim()
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        });

        // Preview Thumbnail
        function previewImage(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('preview');
                const placeholder = document.getElementById('thumbPlaceholder');
                img.src = e.target.result;
                img.style.display = 'block';
                placeholder.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    </script>
@endsection
