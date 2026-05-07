@extends('Staf_administrasi.layouts.adminn')

@section('main-content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Detail Sparepart</h1>

    <div class="card shadow">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5><strong>Kode:</strong> {{ $sparepart->kode_sparepart }}</h5>
                    <h5><strong>Nama:</strong> {{ $sparepart->nama_sparepart }}</h5>
                    <h5><strong>Kategori:</strong> {{ $sparepart->kategori->nama_kategori }}</h5>
                    <h5><strong>Supplier:</strong> {{ $sparepart->supplier->nama_supplier }}</h5>
                </div>
                <div class="col-md-6">
                    <h5><strong>Stok:</strong> {{ $sparepart->stok }}</h5>
                    <h5><strong>Harga Beli:</strong> Rp{{ number_format($sparepart->harga_beli, 0, ',', '.') }}/{{ $sparepart->satuan->nama_satuan }}</h5>
                    <h5><strong>Harga Jual:</strong> Rp{{ number_format($sparepart->harga_jual, 0, ',', '.') }}/{{ $sparepart->satuan->nama_satuan }}</h5>
                </div>
            </div>
            <hr>

            <a href="{{ route('sparepart.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('sparepart.edit', $sparepart->id_sparepart) }}" class="btn btn-primary">Edit</a>
            <form action="{{ route('sparepart.destroy', $sparepart->id_sparepart) }}" method="post" class="d-inline">
                @csrf
                @method('delete')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Hapus sparepart ini?')">Hapus</button>
            </form>
        </div>
    </div>
@endsection
