@extends('Staf_administrasi.layouts.adminn')

@section('main-content')
    <h1 class="h3 mb-4 text-gray-800">{{ $title ?? __('Tambah Pembelian Sparepart') }}</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('pembelian.store') }}" method="post">
                @csrf

                <!-- Pilih Sparepart -->
                <select class="form-control" name="id_sparepart" id="id_sparepart">
                    <option value="">Pilih Sparepart</option>
                    @foreach ($spareparts as $sparepart)
                        <option
                            value="{{ $sparepart->id_sparepart }}"
                            data-supplier="{{ $sparepart->supplier ? $sparepart->supplier->nama_supplier : 'Tidak Ada Supplier' }}"
                            data-harga="{{ $sparepart->harga_beli ?? 0 }}">
                            {{ $sparepart->nama_sparepart }}
                        </option>
                    @endforeach
                </select>


                <!-- Supplier -->
                <div class="form-group">
                    <label for="supplier">Supplier</label>
                    <input type="text" class="form-control" name="supplier" id="supplier" value="{{ old('supplier') }}" readonly>
                </div>

                <!-- Harga Beli -->
                <div class="form-group">
                    <label for="harga_beli">Harga Beli</label>
                    <input type="text" class="form-control" name="harga_beli" id="harga_beli" value="{{ old('harga_beli') }}" readonly>
                </div>

                <!-- Jumlah -->
                <div class="form-group">
                    <label for="jumlah">Jumlah</label>
                    <input type="number" class="form-control @error('jumlah') is-invalid @enderror" name="jumlah" id="jumlah" value="{{ old('jumlah') }}">
                    @error('jumlah')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Total Harga -->
                <div class="form-group">
                    <label for="total_harga">Total Harga</label>
                    <input type="text" class="form-control" name="total_harga" id="total_harga" readonly>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('pembelian.index') }}" class="btn btn-default">Kembali</a>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const selectSparepart = document.getElementById("id_sparepart");
            const supplierInput = document.getElementById("supplier");
            const hargaBeliInput = document.getElementById("harga_beli");
            const jumlahInput = document.getElementById("jumlah");
            const totalHargaInput = document.getElementById("total_harga");

            selectSparepart.addEventListener("change", function () {
                let selectedOption = selectSparepart.options[selectSparepart.selectedIndex];

                let supplier = selectedOption.getAttribute("data-supplier");
                let hargaBeli = selectedOption.getAttribute("data-harga");

                console.log("Supplier:", supplier);  // Debugging
                console.log("Harga Beli:", hargaBeli);  // Debugging

                supplierInput.value = supplier ? supplier : "Tidak Ada Supplier";
                hargaBeliInput.value = hargaBeli ? hargaBeli : 0;

                hitungTotal();
            });

            jumlahInput.addEventListener("input", function () {
                hitungTotal();
            });

            function hitungTotal() {
                let hargaBeli = parseFloat(hargaBeliInput.value) || 0;
                let jumlah = parseInt(jumlahInput.value) || 0;
                let totalHarga = hargaBeli * jumlah;

                totalHargaInput.value = totalHarga.toLocaleString("id-ID");
            }
        });
        </script>
@endsection


