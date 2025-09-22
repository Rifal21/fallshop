@extends('users.layouts.main')
@section('content')
    <div class="d-flex flex-column justify-content-center align-items-center min-vh-100 p-4 bg-light">
        <div class="card shadow-lg border-0 text-center p-4 animate__animated animate__fadeIn">
            @if ($status === 'success')
                <div class="mb-3 text-success">
                    <i class="fas fa-check-circle fa-4x"></i>
                </div>
                <h1 class="h3 fw-bold mb-2 text-success">Pembayaran Berhasil 🎉</h1>
                <p class="mb-0">
                    Terima kasih, pesanan Anda dengan kode
                    <strong>#{{ $order->invoice_number }}</strong> telah berhasil dibayar.
                </p>
            @else
                <div class="mb-3 text-danger">
                    <i class="fas fa-times-circle fa-4x"></i>
                </div>
                <h1 class="h3 fw-bold mb-2 text-danger">Pembayaran Gagal ❌</h1>
                <p class="mb-0">
                    Pesanan Anda dengan kode
                    <strong>#{{ $order->invoice_number }}</strong> tidak berhasil diproses.
                </p>
            @endif

            <div class="mt-4 ">
                <a href="{{ route('profile.order') }}"
                    class="alt-font btn btn-small btn-box-shadow btn-white btn-round-edge left-icon add-to-cart">
                    Lihat Pesanan <i class="fas fa-arrow-right mt-1"></i>
                </a>
            </div>
        </div>
    </div>
@endsection
