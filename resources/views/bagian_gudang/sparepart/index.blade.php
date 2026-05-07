@extends('bagian_gudang.layouts.adminn')

@section('main-content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">{{ $title ?? __('sparepart') }}</h1>

    <!-- Main Content goes here -->
    @if (session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <table class="table table-bordered table-stripped">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Supplier</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sparepartt as $spareparts)
            <tr>
                <td>{{ $spareparts->kode_sparepart }}</td>
                <td>{{ $spareparts->nama_sparepart }}</td>
                <td>{{ $spareparts->kategori->nama_kategori }}</td>
                <td>{{ $spareparts->supplier->nama_supplier }}</td>
                <td>{{ $spareparts->stok }}</td>
                <td>{{ $spareparts->satuan->nama_satuan }}</td>
                <td>
                    <div class="d-flex">
                        <a href="{{ route('sparepartt.edit', $spareparts->id_sparepart) }}" class="btn btn-sm btn-primary mr-2">Edit</a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

     <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $sparepartt->links('pagination::bootstrap-4') }}
    </div>

    <!-- End of Main Content -->
@endsection

{{-- @push('notif')
    @if (session('success'))
        <div class="alert alert-success border-left-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('warning'))
        <div class="alert alert-warning border-left-warning alert-dismissible fade show" role="alert">
            {{ session('warning') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-success border-left-success" role="alert">
            {{ session('status') }}
        </div>
    @endif
@endpush --}}
