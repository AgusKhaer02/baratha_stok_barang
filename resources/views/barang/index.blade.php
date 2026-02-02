@extends('template')

@section('title', 'Daftar Barang')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-box-seam me-2"></i>Daftar Stok Barang</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateBarang">
            <i class="bi bi-plus-lg"></i> Tambah Barang
        </button>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Stok</th>
                        <th>Lokasi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($barangs as $b)
                        <tr>
                            <td><code>{{ $b->kode }}</code></td>
                            <td>{{ $b->nama }}</td>
                            <td>
                                <span class="badge {{ $b->stok < 10 ? 'bg-danger' : 'bg-success' }}">
                                    {{ $b->stok }}
                                </span>
                                @if($b->stok < 10)
                                    <small class="text-danger d-block fw-bold" style="font-size: 0.7rem;">STOK RENDAH</small>
                                @endif
                            </td>
                            <td>{{ $b->lokasi_rak }}</td>
                            <td class="text-center">
                                <a href="{{ route('barang.edit', $b->id) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('barang.destroy', $b->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Pindahkan ke sampah?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalCreateBarang" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('barang.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Barang Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kode Barang</label>
                        <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror" placeholder="BRG-xxx" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Barang</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Stok Awal</label>
                            <input type="number" name="stok" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Lokasi Rak</label>
                            <input type="text" name="lokasi_rak" class="form-control" placeholder="A-1">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
