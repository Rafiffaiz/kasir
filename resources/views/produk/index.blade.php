@extends('layouts.app')

@section('content')
<div class="container">

    <h4 class="mb-3">Data Produk</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- FORM TAMBAH / EDIT --}}
    <div class="card mb-4">
        <div class="card-body">
            <form
                action="{{ isset($editProduk) ? url('/produk/'.$editProduk->ProdukId) : url('/produk') }}"
                method="POST">

                @csrf
                @if(isset($editProduk))
                    @method('PUT')
                @endif

                <div class="row g-2">
                    <div class="col">
                        <input type="text"
                               name="NamaProduk"
                               class="form-control"
                               placeholder="Nama Produk"
                               value="{{ $editProduk->NamaProduk ?? '' }}"
                               required>
                    </div>
                    <div class="col">
                        <input type="number"
                               name="Harga"
                               class="form-control"
                               placeholder="Harga"
                               value="{{ $editProduk->Harga ?? '' }}"
                               required>
                    </div>
                    <div class="col">
                        <input type="number"
                               name="Stok"
                               class="form-control"
                               placeholder="Stok"
                               value="{{ $editProduk->Stok ?? '' }}"
                               required>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-{{ isset($editProduk) ? 'warning' : 'primary' }}">
                            {{ isset($editProduk) ? 'Update' : 'Tambah' }}
                        </button>

                        @if(isset($editProduk))
                            <a href="/produk" class="btn btn-secondary">Batal</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produks as $p)
                    <tr>
                        <td>{{ $p->NamaProduk }}</td>
                        <td>Rp {{ number_format($p->Harga, 0, ',', '.') }}</td>
                        <td>{{ $p->Stok }}</td>
                        <td>
                            <a href="/produk/{{ $p->ProdukId }}/edit"
                               class="btn btn-sm btn-warning">
                               Edit
                            </a>

                            <form action="/produk/{{ $p->ProdukId }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus produk?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $produks->links() }}
        </div>
    </div>

</div>
@endsection
