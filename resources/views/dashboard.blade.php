@extends('layouts.app')

@section('content')
<div class="container mt-4">
    @csrf

    {{-- Menu Cards --}}
    <div class="row g-4">

        <div class="col-md-4">
            <a href="/produk" class="text-decoration-none">
                <div class="card shadow-sm h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Produk</h5>
                        <p class="text-muted small">Kelola data produk</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="/pelanggan" class="text-decoration-none">
                <div class="card shadow-sm h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Pelanggan</h5>
                        <p class="text-muted small">Data pelanggan</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="/transaksi/create" class="text-decoration-none">
                <div class="card shadow-sm h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Transaksi</h5>
                        <p class="text-muted small">Buat transaksi baru</p>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>
@endsection
