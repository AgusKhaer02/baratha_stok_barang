@extends('template')

@section('title', 'Transaksi Stok')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-arrow-left-right me-2"></i>Transaksi Stok Barang</h2>
            <a href="{{ route('transaksi.trash') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-archive me-1"></i> Lihat Arsip Terhapus
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white fw-bold">Input Perubahan Stok</div>
            <div class="card-body">
                <form action="{{ route('transaksi.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Barang</label>
                        <select name="barang_id" class="form-select @error('barang_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $b)
                                <option value="{{ $b->id }}">{{ $b->kode }} - {{ $b->nama }} (Sisa: {{ $b->stok }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tipe Transaksi</label>
                        <div class="d-flex gap-3 mt-1">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="tipe_transaksi" id="masuk" value="masuk" checked>
                                <label class="form-check-label text-success fw-bold" for="masuk">MASUK (+)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="tipe_transaksi" id="keluar" value="keluar">
                                <label class="form-check-label text-danger fw-bold" for="keluar">KELUAR (-)</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah (Qty)</label>
                        <input type="number" name="jumlah" class="form-control" min="1" required placeholder="0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal & Waktu</label>
                        <input type="datetime-local" name="tanggal" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-2 fw-bold">
                        <i class="bi bi-save me-1"></i> Proses Transaksi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm py-2">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm py-2">{{ session('error') }}</div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu</th>
                            <th>Barang</th>
                            <th>Aksi</th>
                            <th>Qty</th>
                            <th class="text-center">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $t)
                        <tr>
                            <td><small class="text-muted">{{ \Carbon\Carbon::parse($t->tanggal)->format('d/m H:i') }}</small></td>
                            <td>
                                <strong>{{ $t->barang->nama }}</strong><br>
                                <small class="text-muted">{{ $t->barang->kode }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $t->tipe_transaksi == 'masuk' ? 'bg-success' : 'bg-danger' }}">
                                    {{ strtoupper($t->tipe_transaksi) }}
                                </span>
                            </td>
                            <td class="fw-bold {{ $t->tipe_transaksi == 'masuk' ? 'text-success' : 'text-danger' }}">
                                {{ $t->tipe_transaksi == 'masuk' ? '+' : '-' }}{{ $t->jumlah }}
                            </td>
                            <td class="text-center">
                                <form action="{{ route('transaksi.destroy', $t->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" onclick="return confirm('Hapus riwayat transaksi ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Belum ada aktivitas transaksi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
