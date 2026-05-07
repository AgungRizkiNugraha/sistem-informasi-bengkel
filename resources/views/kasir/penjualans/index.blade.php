@extends('kasir.layouts.adminn')

@section('main-content')
    <h1 class="h3 mb-4 text-gray-800">{{ $title ?? __('Transaksi Penjualan') }}</h1>

    @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="row">
        <!-- Data Sparepart -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>Data Sparepart</h5>
                </div>
                <div class="card-body">
                    <!-- Form Pencarian Sparepart -->
                    <form method="GET" action="{{ route('penjualansindex') }}">
                        <div class="input-group mb-3">
                            <input type="text" name="search" value="{{ request()->get('search') }}" class="form-control" placeholder="Cari sparepart...">
                            <button class="btn btn-primary" type="submit">Cari</button>
                        </div>
                    </form>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Stok</th>
                                <th>Harga Jual</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sparepart as $spareparts)
                                <tr>
                                    <td>{{ $spareparts->kode_sparepart }}</td>
                                    <td>{{ $spareparts->nama_sparepart }}</td>
                                    <td>{{ $spareparts->stok }}</td>
                                    <td>Rp {{ number_format($spareparts->harga_jual, 0, ',', '.') }}/{{ $spareparts->satuan->nama_satuan }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-success"
                                            onclick="addToCart({{ $spareparts->id_sparepart }}, '{{ $spareparts->nama_sparepart }}', '{{ $spareparts->harga_jual }}', 'Sparepart')">
                                            Beli
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada sparepart tersedia</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-center">
                        {{ $sparepart->appends(['search' => request()->get('search')])->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>

            <!-- Form Tambah Jasa -->
            <div class="card mt-3">
                <div class="card-header bg-warning text-white">
                    <h5>Tambah Jasa</h5>
                </div>
                <div class="card-body">
                    <input type="text" id="namaJasa" class="form-control mb-2" placeholder="Nama Jasa">
                    <input type="number" id="hargaJasa" class="form-control mb-2" placeholder="Harga Jasa">
                    <button class="btn btn-sm btn-warning" onclick="addJasaToCart()">Tambah Jasa</button>
                </div>
            </div>
        </div>

        <!-- Keranjang Pembelian -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5>Keranjang Pembelian</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="namaKonsumen" class="form-label">Nama Konsumen / Merk motor :</label>
                        <input type="text" id="namaKonsumen" class="form-control" placeholder="Masukkan nama konsumen / Merk motor">
                    </div>
                    <table class="table table-bordered table-striped" id="cart-table">
                        <thead>
                            <tr>
                                <th>Nama Sparepart / Jasa</th>
                                <th>Harga Satuan</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                    <h5 class="text-right">Total Keseluruhan: <span id="grand-total">Rp 0</span></h5>
                    <button id="checkout-btn" class="btn btn-primary">Selesaikan Pembelian</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let cart = [];

        function addToCart(id, name, price, type) {
            price = parseFloat(price.toString().replace(/\./g, ''));
            let existingItem = cart.find(item => item.id === id && item.type === type);
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({ id, name, price, quantity: 1, type });
            }
            renderCart();
        }

        function addJasaToCart() {
            let name = document.getElementById('namaJasa').value.trim();
            let price = document.getElementById('hargaJasa').value.replace(/\./g, '');
            price = parseFloat(price);

            if (!name || isNaN(price) || price <= 0) {
                Swal.fire("Oops!", "Nama jasa dan harga harus diisi dengan benar!", "warning");
                return;
            }

            cart.push({ id: null, name, price, quantity: 1, type: "Jasa" });
            renderCart();

            document.getElementById('namaJasa').value = '';
            document.getElementById('hargaJasa').value = '';
        }

        function renderCart() {
            let tbody = document.querySelector('#cart-table tbody');
            tbody.innerHTML = '';
            let grandTotal = 0;

            cart.forEach((item, index) => {
                let total = item.price * item.quantity;
                grandTotal += total;
                let row = `
                    <tr>
                        <td>${item.name} (${item.type})</td>
                        <td>Rp ${item.price.toLocaleString()}</td>
                        <td>
                            <input type="number" min="1" value="${item.quantity}" onchange="updateQuantity(${index}, this.value)">
                        </td>
                        <td>Rp ${total.toLocaleString()}</td>
                        <td>
                            <button class="btn btn-danger btn-sm" onclick="removeFromCart(${index})">Hapus</button>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
            document.getElementById('grand-total').innerText = `Rp ${grandTotal.toLocaleString()}`;
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
            renderCart();
        }

        document.getElementById("checkout-btn").addEventListener("click", function () {
            let namaKonsumen = document.getElementById("namaKonsumen").value.trim();

            if (!namaKonsumen) {
                Swal.fire("Oops!", "Nama konsumen harus diisi!", "warning");
                return;
            }

            if (cart.length === 0) {
                Swal.fire("Oops!", "Keranjang belanja kosong!", "warning");
                return;
            }

            fetch("{{ route('penjualansstore') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                },
                body: JSON.stringify({ nama_konsumen: namaKonsumen, cart: cart }),
            })
            .then(response => response.json())
            .then(data => {
                Swal.fire({
                    icon: data.success ? "success" : "error",
                    title: data.success ? "Pembelian Berhasil" : "Gagal",
                    text: data.message,
                }).then(() => {
                    if (data.success) window.location.href = data.print_url;
                });
            })
            .catch(() => Swal.fire("Error!", "Terjadi kesalahan pada server.", "error"));
        });
    </script>
@endsection
