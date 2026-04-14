@extends('layout.layout_dashboard')

@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                {{-- Back link --}}
                <a href="{{ route('categories.index') }}"
                    class="d-inline-flex align-items-center gap-1 text-muted text-decoration-none small mb-3">
                    <i class="bi bi-arrow-left"></i> Kembali ke Daftar Kategori
                </a>

                <div class="card border-0 rounded-4 shadow-sm overflow-hidden">

                    {{-- Header --}}
                    <div class="card-header bg-white border-bottom px-4 pt-4 pb-3">
                        <p class="text-muted mb-1 small text-uppercase fw-semibold"
                            style="font-size: 11px; letter-spacing: .08em;">
                            Master Data
                        </p>
                        <h5 class="mb-0 fw-semibold">Edit Kategori</h5>
                    </div>

                    {{-- Body --}}
                    <div class="card-body px-4 py-4">
                        <form action="{{ route('categories.update', $category->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            {{-- Nama --}}
                            <div class="mb-4">
                                <label class="form-label fw-medium small">Nama Kategori</label>
                                <input type="text" id="name" name="name"
                                    value="{{ old('name', $category->name) }}"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Contoh: Perhotelan">

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                {{-- Slug preview --}}
                                <div class="mt-2 px-3 py-2 bg-light rounded-3 border d-flex align-items-center gap-2">
                                    <span class="text-muted small">Slug:</span>
                                    <code id="slugPreview" class="small text-dark">
                                        {{ $category->slug }}
                                    </code>
                                </div>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="mb-4">
                                <label class="form-label fw-medium small">
                                    Deskripsi
                                    <span class="text-muted fw-normal">(opsional)</span>
                                </label>
                                <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror"
                                    placeholder="Tuliskan deskripsi singkat kategori ini...">{{ old('description', $category->description) }}</textarea>

                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Actions --}}
                            <div class="border-top pt-3 d-flex justify-content-end gap-2">
                                <a href="{{ route('categories.index') }}" class="btn btn-light rounded-pill px-4">
                                    Batal
                                </a>

                                <button type="submit" class="btn btn-dark rounded-pill px-4">
                                    Update Kategori
                                </button>
                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        const nameInput = document.getElementById('name');
        const slugPreview = document.getElementById('slugPreview');

        nameInput.addEventListener('input', function() {
            const slug = this.value
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .trim()
                .replace(/\s+/g, '-');

            slugPreview.textContent = slug || '-';
        });
    </script>
@endsection
