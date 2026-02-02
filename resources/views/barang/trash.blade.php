@extends('template')

@section('title', 'Sampah Data')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-danger"><i class="bi bi-trash3 me-2"></i>Keranjang Sampah</h2>
        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Data</th>
                        <th>Keterangan</th>
                        <th>Dihapus Pada</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $b)
                        <tr>
                            <td><strong>{{ $b->nama }}</strong><br><small class="text-muted">{{ $b->kode }}</small></td>
                            <td>Stok Terakhir: {{ $b->stok }}</td>
                            <td>{{ $b->deleted_at->format('d/m/Y H:i') }}</td>
                            <td class="text-center">
                                <form action="{{ route('barang.restore', $b->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success">Restore</button>
                                </form>
                                <form action="{{ route('barang.forceDelete', $b->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus permanen?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">Tempat sampah kosong.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
