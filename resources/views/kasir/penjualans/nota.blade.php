@extends('kasir.layouts.adminn')

@section('main-content')
    <style>
        /* Styling untuk cetak thermal printer */
        @media print {
            body {
                font-family: 'Courier New', Courier, monospace;
                font-size: 12px;
                width: 58mm; /* Sesuai ukuran struk kecil */
                margin: 0;
                padding: 0;
            }
            .nota {
                text-align: center;
            }
            .nota table {
                width: 100%;
                border-collapse: collapse;
            }
            .nota th, .nota td {
                text-align: left;
                font-size: 12px;
            }
            .nota .total {
                font-weight: bold;
                font-size: 14px;
            }
            hr {
                border: 1px dashed black;
            }
            .hidden-print {
                display: none;
            }
        }
    </style>

    <div class="nota">
        <h3>Bengkel Kuncoro Motor</h3>
        <p>Desa Jambar, Kabupaten Kuningan</p>
        <p>Telp: (0232) 123456</p>
        <hr>

        <p>No. Transaksi: {{ $transaksi->id_transaksi }}</p>
        <p>Tanggal: {{ \Carbon\Carbon::parse($transaksi->created_at)->format('d-m-Y H:i') }}</p>
        <p>{{ $transaksi->nama_konsumen }}</p>
        <hr>

        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @php $totalHarga = 0; @endphp
                @foreach($penjualan as $item)
                    <tr>
                        <td>
                            {{ $item->sparepart->nama_sparepart ?? $item->nama_jasa ?? 'Jasa' }}
                        </td>
                        <td>{{ $item->jumlah }}</td>
                        <td>{{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                        <td>{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                    </tr>
                    @php $totalHarga += $item->total_harga; @endphp
                @endforeach
            </tbody>

        </table>
        <hr>
        <p class="total">Total: Rp {{ number_format($totalHarga, 0, ',', '.') }}</p>
        <hr>

        <p>Terima kasih telah berbelanja!</p>
        <p>Barang yang sudah dibeli tidak dapat dikembalikan</p>
        <hr>

        <button onclick="window.print()" class="btn btn-primary mt-3 hidden-print">Cetak Nota</button>
        <a href="{{ route('penjualansindex') }}" class="btn btn-secondary mt-3 hidden-print">Kembali</a>
    </div>
@endsection
