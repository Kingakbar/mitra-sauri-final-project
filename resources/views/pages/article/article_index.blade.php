@extends('layout.layout_dashboard')

@section('content')
    <div class="container-fluid">

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-semibold">Data Artikel</h5>
                <a href="{{ route('articles.create') }}" class="btn btn-primary rounded-pill px-4">
                    + Tambah Artikel
                </a>
            </div>

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="categoryTable">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th>Thumbnail</th>
                                <th>Judul</th>
                                <th>Slug</th>
                                <th>Status</th>
                                <th>Views</th>
                                <th width="18%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($articles as $article)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        @if ($article->thumbnail)
                                            <img src="{{ asset('storage/' . $article->thumbnail) }}" width="60"
                                                class="rounded-3">
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td class="fw-medium">
                                        {{ $article->title }}
                                    </td>

                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            {{ $article->slug }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ($article->is_published)
                                            <span class="badge bg-success">Published</span>
                                        @else
                                            <span class="badge bg-secondary">Draft</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $article->views ?? 0 }}
                                        </span>
                                    </td>

                                    <td class="text-center">


                                        <a href="{{ route('articles.edit', $article->id) }}"
                                            class="btn btn-sm btn-warning rounded-pill px-3">
                                            Edit
                                        </a>

                                        <form action="{{ route('articles.destroy', $article->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Yakin hapus artikel ini?')">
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

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $articles->links() }}
                </div>

            </div>
        </div>

    </div>
@endsection
