@extends('layout.layout_dashboard')

@section('content')
    <div class="container-fluid">

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Edit Gambar Gallery</h5>
            </div>

            <div class="card-body">

                {{-- Error --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Terjadi kesalahan!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row justify-content-center">
                        <div class="col-lg-6">

                            {{-- Upload Area --}}
                            <div class="mb-4 text-center">
                                <label class="form-label fw-semibold d-block mb-3">
                                    Ganti Gambar
                                </label>

                                <div class="upload-box" onclick="document.getElementById('imageInput').click()">

                                    <input type="file" name="image" id="imageInput" class="d-none" accept="image/*"
                                        onchange="previewImage(event)">

                                    {{-- Preview --}}
                                    <img id="preview" src="{{ asset('storage/' . $gallery->image) }}" class="preview-img"
                                        style="display:block;">

                                    {{-- Placeholder --}}
                                    <div id="placeholder" class="placeholder-box" style="display:none;">
                                        <div class="icon">🖼️</div>
                                        <p class="mb-1 fw-medium">Klik untuk ganti gambar</p>
                                    </div>

                                </div>

                                <small class="text-muted d-block mt-2">
                                    Klik gambar untuk mengganti
                                </small>
                            </div>

                            {{-- Button --}}
                            <div class="d-grid">
                                <button class="btn btn-primary rounded-pill py-2">
                                    Update Gambar
                                </button>
                            </div>

                            <div class="d-grid mt-2">
                                <a href="{{ route('galleries.index') }}" class="btn btn-light rounded-pill py-2">
                                    Batal
                                </a>
                            </div>

                        </div>
                    </div>

                </form>

            </div>
        </div>

    </div>
@endsection


@section('scripts')
    <style>
        /* Upload Box */
        .upload-box {
            border: 2px dashed #dee2e6;
            border-radius: 16px;
            padding: 20px;
            cursor: pointer;
            position: relative;
            min-height: 250px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #fafafa;
        }

        /* Hover */
        .upload-box:hover {
            border-color: #0d6efd;
            background: #f8fbff;
        }

        /* Preview */
        .preview-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Placeholder */
        .placeholder-box {
            text-align: center;
            color: #6c757d;
        }

        .placeholder-box .icon {
            font-size: 42px;
            margin-bottom: 10px;
        }
    </style>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();

            reader.onload = function(e) {
                const preview = document.getElementById('preview');

                preview.src = e.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(file);
        }
    </script>
@endsection
