@extends('Staf_administrasi.layouts.adminn')

@section('main-content')
    <h1 class="h3 mb-4 text-gray-800">{{ $title ?? __('Pembelian Sparepart') }}</h1>

    <div class="row">
        <!-- Form Tambah Pembelian -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Tambah Pembelian</h5>

                    <!-- Input pencarian sparepart -->
                    <div class="form-group">
                        <label for="search_sparepart">Cari Sparepart</label>
                        <input type="text" class="form-control" id="search_sparepart" placeholder="Ketik nama sparepart...">
                    </div>

                    <form action="{{ route('pembelian.store') }}" method="post">
                        @csrf

                        <div class="form-group">
                            <label for="id_sparepart">Pilih Sparepart</label>
                            <select class="form-control" name="id_sparepart" id="id_sparepart">
                                <option value="">Pilih Sparepart</option>
                                @foreach ($spareparts as $sparepart)
                                    <option
                                        value="{{ $sparepart->id_sparepart }}"
                                        data-supplier="{{ $sparepart->supplier ? $sparepart->supplier->nama_supplier : 'Tidak Ada Supplier' }}"
                                        data-harga="{{ $sparepart->harga_beli ?? 0 }}"
                                        {{ isset($selectedSparepart) && $selectedSparepart == $sparepart->id_sparepart ? 'selected' : '' }}>
                                        {{ $sparepart->nama_sparepart }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="supplier">Supplier</label>
                            <input type="text" class="form-control" name="supplier" id="supplier" readonly>
                        </div>

                        <div class="form-group">
                            <label for="harga_beli">Harga Beli</label>
                            <input type="text" class="form-control" name="harga_beli" id="harga_beli" readonly>
                        </div>

                        <div class="form-group">
                            <label for="jumlah">Jumlah</label>
                            <input type="number" class="form-control" name="jumlah" id="jumlah"
                                   value="{{ $jumlahRestock ?? '' }}">
                        </div>

                        <div class="form-group">
                            <label for="total_harga">Total Harga</label>
                            <input type="text" class="form-control" name="total_harga" id="total_harga" readonly>
                        </div>

                        <button type="submit" class="btn btn-primary">Beli</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Pembelian -->
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Daftar Pembelian</h5>
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama Sparepart</th>
                                <th>Supplier</th>
                                <th>Harga Beli</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pembelian as $pembelians)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($pembelians->created_at)->format('Y-m-d') }}</td>
                                    <td>{{ $pembelians->sparepart->nama_sparepart }}</td>
                                    <td>{{ $pembelians->sparepart->supplier->nama_supplier }}</td>
                                    <td>Rp {{ number_format($pembelians->harga_beli, 0, ',', '.') }}</td>
                                    <td>{{ $pembelians->jumlah }}</td>
                                    <td>Rp {{ number_format($pembelians->total_harga, 0, ',', '.') }}</td>
                                    <td>{{ $pembelians->status_custom }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center">
                        {{ $pembelian->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const selectSparepart = document.getElementById("id_sparepart");
            const supplierInput = document.getElementById("supplier");
            const hargaBeliInput = document.getElementById("harga_beli");
            const jumlahInput = document.getElementById("jumlah");
            const totalHargaInput = document.getElementById("total_harga");
            const searchSparepart = document.getElementById("search_sparepart");

            function updateData() {
                let selectedOption = selectSparepart.options[selectSparepart.selectedIndex];
                let supplier = selectedOption.getAttribute("data-supplier");
                let hargaBeli = selectedOption.getAttribute("data-harga");

                supplierInput.value = supplier ? supplier : "Tidak Ada Supplier";
                hargaBeliInput.value = hargaBeli ? hargaBeli : 0;
                hitungTotal();
            }

            function hitungTotal() {
                let hargaBeli = parseFloat(hargaBeliInput.value) || 0;
                let jumlah = parseInt(jumlahInput.value) || 0;
                let totalHarga = hargaBeli * jumlah;
                totalHargaInput.value = totalHarga.toLocaleString("id-ID");
            }

            function filterSparepart() {
                let searchText = searchSparepart.value.toLowerCase();
                for (let option of selectSparepart.options) {
                    let sparepartName = option.text.toLowerCase();
                    option.hidden = searchText && !sparepartName.includes(searchText);
                }
            }

            updateData();
            selectSparepart.addEventListener("change", updateData);
            jumlahInput.addEventListener("input", hitungTotal);
            searchSparepart.addEventListener("input", filterSparepart);
        });
    </script>

    <!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // SweetAlert Konfirmasi Hapus
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function () {
                let form = this.closest('.delete-form');
                let id = this.getAttribute('data-id');

                Swal.fire({
                    title: "Apakah Anda yakin?",
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Ya, Hapus!",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // SweetAlert Jika Berhasil Ditambah / Diedit
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Sukses!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3000
            });
        @endif
    });
</script>
@endsection
