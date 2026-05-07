@extends('bagian_gudang.layouts.adminn')

@section('main-content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">{{ $title ?? __('Edit Sparepart') }}</h1>

    <!-- Main Content -->
    <div class="card">
        <div class="card-body">
            <form action="{{ route('sparepartt.update', $sparepartt->id_sparepart) }}" method="post">
                @csrf
                @method('put')
                <div class="form-group">
                    <label for="kode_sparepart">Kode Sparepart</label>
                    <input type="text" class="form-control @error('kode_sparepart') is-invalid @enderror"
                        name="kode_sparepart" id="kode_sparepart" placeholder="Masukkan kode sparepart"
                        autocomplete="off" value="{{ old('kode_sparepart',$sparepartt->kode_sparepart) }}">
                    @error('kode_sparepart')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nama_sparepart">Nama Sparepart</label>
                    <input type="text" class="form-control @error('nama_sparepart') is-invalid @enderror"
                        name="nama_sparepart" id="nama_sparepart" placeholder="Masukkan nama sparepart"
                        autocomplete="off" value="{{ old('nama_sparepart',$sparepartt->nama_sparepart) }}">
                    @error('nama_sparepart')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="id_kategori">Kategori</label>
                    <select class="form-control @error('id_kategori') is-invalid @enderror"
                            name="id_kategori" id="id_kategori">
                        <option value="" disabled {{ old('id_kategori', $kategori->id_kategori ?? '') == '' ? 'selected' : '' }}>
                            Pilih Kategori
                        </option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id_kategori }}"
                                {{ old('id_kategori', $sparepartt->id_kategori ?? '') == $kategori->id_kategori ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_kategori')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="id_supplier">Supplier</label>
                    <select class="form-control @error('id_supplier') is-invalid @enderror"
                            name="id_supplier" id="id_supplier">
                        <option value="" disabled {{ old('id_supplier', $supplier->id_supplier ?? '') == '' ? 'selected' : '' }}>
                            Pilih Supplier
                        </option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id_supplier }}"
                                {{ old('id_supplier', $sparepartt->id_supplier ?? '') == $supplier->id_supplier ? 'selected' : '' }}>
                                {{ $supplier->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_supplier')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>



                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input type="text" class="form-control @error('stok') is-invalid @enderror"
                        name="stok" id="stok" placeholder="Masukkan stok"
                        autocomplete="off" value="{{ old('stok',$sparepartt->stok) }}">
                    @error('stok')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="id_satuan">Satuan</label>
                    <select class="form-control @error('id_satuan') is-invalid @enderror"
                            name="id_satuan" id="id_satuan">
                        <option value="" disabled {{ old('id_satuan', $satuan->id_satuan ?? '') == '' ? 'selected' : '' }}>
                            Pilih Kategori
                        </option>
                        @foreach ($satuans as $satuan)
                            <option value="{{ $satuan->id_satuan }}"
                                {{ old('id_satuan', $sparepartt->id_satuan ?? '') == $satuan->id_satuan ? 'selected' : '' }}>
                                {{ $satuan->nama_satuan }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_satuan')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    {{-- <label for="harga_beli">Harga Beli</label> --}}
                    <input type="hidden" class="form-control @error('harga_beli') is-invalid @enderror"
                        name="harga_beli" id="harga_beli" placeholder="Masukkan harga beli"
                        autocomplete="off" value="{{ old('harga_beli',$sparepartt->harga_beli) }}">
                    @error('harga_beli')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    {{-- <label for="harga_jual">Harga Jual</label> --}}
                    <input type="hidden" class="form-control @error('harga_jual') is-invalid @enderror"
                        name="harga_jual" id="harga_jual" placeholder="Masukkan harga jual"
                        autocomplete="off" value="{{ old('harga_jual',$sparepartt->harga_jual) }}">
                    @error('harga_jual')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('sparepartt.index') }}" class="btn btn-default">Kembali</a>
            </form>
        </div>
    </div>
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
