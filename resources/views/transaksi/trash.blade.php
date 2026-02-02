@extends('template')

@section('title', 'Sampah Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('transaksi.index') }}">Transaksi</a></li>
                <li class="breadcrumb-item active">Sampah</li>
            </ol>
        </nav>
        <h2 class="text-secondary"><i class="bi bi-trash3 me-2"></i>Arsip Transaksi Terhapus</h2>
    </div>
    <a href="{{ route('transaksi.index') }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali ke Transaksi
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Waktu</th>
                    <th>Barang</th>
                    <th>Tipe</th>
                    <th>Jumlah</th>
                    <th>Hapus Pada</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $t)
                <tr>
                    <td><small>{{ \Carbon\Carbon::parse($t->tanggal)->format('d M, H:i') }}</small></td>
                    <td>
                        <strong>{{ $t->barang->nama ?? 'Barang Terhapus' }}</strong><br>
                        <small class="text-muted">{{ $t->barang->kode ?? '-' }}</small>
                    </td>
                    <td>
                        <span class="badge {{ $t->tipe_transaksi == 'masuk' ? 'bg-success' : 'bg-danger' }}">
                            {{ strtoupper($t->tipe_transaksi) }}
                        </span>
                    </td>
                    <td>{{ $t->jumlah }}</td>
                    <td><small class="text-danger">{{ $t->deleted_at->diffForHumans() }}</small></td>
                    <td class="text-center">
                        <form action="{{ route('transaksi.restore', $t->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success" title="Pulihkan">
                                <i class="bi bi-arrow-counterclockwise"></i> Restore
                            </button>
                        </form>
                        <form action="{{ route('transaksi.forceDelete', $t->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus permanen?')">
                                <i class="bi bi-fire"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-info-circle fs-2 d-block mb-2"></i>
                        Tidak ada arsip transaksi.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <div class="alert alert-warning border-0 small shadow-sm">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Penting:</strong> Memulihkan transaksi tidak akan mengembalikan stok jika data barang induk sudah dihapus permanen.
    </div>
</div>
@endsection
