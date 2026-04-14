@extends('layout.layout_dashboard')

@section('content')
    <div class="container-fluid">

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Upload Gambar Gallery</h5>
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

                <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row justify-content-center">
                        <div class="col-lg-6">

                            {{-- Upload Area --}}
                            <div class="mb-4 text-center">
                                <label class="form-label fw-semibold d-block mb-3">
                                    Upload Gambar
                                </label>

                                <div class="border rounded-4 p-4 position-relative"
                                    style="border-style: dashed; cursor:pointer;"
                                    onclick="document.getElementById('imageInput').click()">

                                    <input type="file" name="image" id="imageInput" class="d-none" accept="image/*"
                                        onchange="previewImage(event)" required>

                                    {{-- Preview --}}
                                    <img id="preview" src="" class="img-fluid rounded-3 mb-3"
                                        style="display:none; max-height:200px;">

                                    {{-- Placeholder --}}
                                    <div id="placeholder">
                                        <div style="font-size:40px;">🖼️</div>
                                        <p class="mb-1 fw-medium">Klik untuk upload gambar</p>
                                        <small class="text-muted">Format: JPG, PNG (Max 2MB)</small>
                                    </div>

                                </div>
                            </div>

                            {{-- Button --}}
                            <div class="d-grid">
                                <button class="btn btn-primary rounded-pill py-2">
                                    Simpan Gambar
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
    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('preview');
                const placeholder = document.getElementById('placeholder');

                preview.src = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    </script>
@endsection
