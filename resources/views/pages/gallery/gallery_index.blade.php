@extends('layout.layout_dashboard')

@section('content')
    <div class="container-fluid">

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-semibold">Data Gallery</h5>
                <a href="{{ route('galleries.create') }}" class="btn btn-primary rounded-pill px-4">
                    + Upload Gambar
                </a>
            </div>

            <div class="card-body">

                {{-- Success --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="categoryTable" class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th>Preview</th>
                                <th>Nama File</th>
                                <th>Tanggal Upload</th>
                                <th width="20%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($galleries as $gallery)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    {{-- Preview --}}
                                    <td>
                                        <img src="{{ asset('storage/' . $gallery->image) }}" width="80"
                                            class="rounded-3 border">
                                    </td>

                                    {{-- Nama File --}}
                                    <td class="fw-medium">
                                        {{ basename($gallery->image) }}
                                    </td>

                                    {{-- Tanggal --}}
                                    <td>
                                        {{ $gallery->created_at->format('d M Y') }}
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="text-center">

                                        <a href="{{ route('galleries.edit', $gallery->id) }}"
                                            class="btn btn-sm btn-warning rounded-pill px-3">
                                            Edit
                                        </a>

                                        <form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Yakin hapus gambar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger rounded-pill px-3">
                                                Hapus
                                            </button>
                                        </form>

                                    </td>

                                </tr>
                            @empty
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
@endsection
