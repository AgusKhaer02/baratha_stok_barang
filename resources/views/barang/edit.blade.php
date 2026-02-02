@extends('template')

@section('title', 'Edit ' . $barang->nama)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 fw-bold">
                <i class="bi bi-pencil-square me-2"></i>Edit Data Barang
            </div>
            <div class="card-body p-4">
                <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">Kode Barang</label>
                        <input type="text" class="form-control bg-light" value="{{ $barang->kode }}" readonly>
                        <small class="text-muted italic">*Kode barang tidak dapat diubah</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Barang</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $barang->nama) }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Lokasi Rak</label>
                        <input type="text" name="lokasi_rak" class="form-control" value="{{ old('lokasi_rak', $barang->lokasi_rak) }}" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">Update Barang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
