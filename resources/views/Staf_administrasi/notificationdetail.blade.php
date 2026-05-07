@extends('Staf_administrasi.layouts.adminn')

@section('main-content')
<div class="container-fluid mt-4">
    <h4 class="mb-4">Semua Notifikasi Stok Sparepart</h4>

    @if ($notifications->count() > 0)
        <div class="list-group">
            @foreach ($notifications as $notification)
                <div class="list-group-item list-group-item-action shadow-sm rounded mb-2">
                    <div class="d-flex w-100 justify-content-between">
                        <small class="text-muted">{{ \Carbon\Carbon::parse($notification->created_at)->format('d-m-Y H:i') }}</small>
                    
                    </div>
                    <p class="mt-2 mb-1">{{ $notification->message }}</p>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info text-center">
            Tidak ada notifikasi ditemukan.
        </div>
    @endif
</div>
@endsection
