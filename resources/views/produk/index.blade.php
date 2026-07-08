@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 mt-2">
    <h1 class="h3 mb-0">Daftar Produk Tersedia</h1>

    <div>
        <a href="/produk/create" class="btn btn-primary">
            Tambah Produk Baru
        </a>

        <a href="/produk/cetak-pdf" class="btn btn-danger">
            Ekspor PDF
        </a>
    </div>
</div>

<div class="row">
    @foreach($data_produk as $item)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">

                @if($item->gambar)
                    <img src="{{ asset('storage/'.$item->gambar) }}"
                         class="card-img-top"
                         style="height:200px; object-fit:cover;">
                @endif

                <div class="card-body">
                    <h5>{{ $item->nama_produk }}</h5>
                    <p>Rp {{ number_format($item->harga,0,',','.') }}</p>
                    <p>{{ $item->deskripsi }}</p>
                    <p>Stok: {{ $item->stok }}</p>

                    <a href="/produk/{{ $item->id }}/edit"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="/produk/{{ $item->id }}"
                          method="POST"
                          class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection