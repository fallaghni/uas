@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Manajemen Kategori Kopi</h3>
    <form action="{{ route('admin.categories.index') }}" method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari kategori..." value="{{ $search ?? '' }}">
        <button type="submit" class="btn btn-espresso btn-sm">Cari</button>
    </form>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="admin-card p-3">
            <h6 class="fw-bold mb-3">Tambah Kategori</h6>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="mb-2">
                    <input type="text" name="name" class="form-control" placeholder="Nama Kategori (misal: Arabica)" required>
                </div>
                <div class="mb-3">
                    <textarea name="description" class="form-control" rows="2" placeholder="Deskripsi singkat"></textarea>
                </div>
                <button class="btn btn-coffee btn-sm w-100">Simpan</button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="admin-card overflow-hidden">
            <table class="table table-coffee align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                    <tr>
                        <td class="fw-bold">{{ $cat->name }}</td>
                        <td>{{ $cat->description ?? '-' }}</td>
                        <td>
                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center py-4 text-muted">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection