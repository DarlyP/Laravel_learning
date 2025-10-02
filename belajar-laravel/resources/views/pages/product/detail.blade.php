@extends('layouts.master')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <h1>Halaman Detail Product</h1>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            Detail Product
    </div>

    <div class="card-body">
        <img src="https://placehold.co/600x400" alt="Gambar Produk" class="mb-3">
        <p>Nama Produk : {{ $product['nama_products'] }}</p>
        <p>Harga Produk : {{ $product['harga_products'] }}</p>
        <p>Deskripsi Produk : {{ $product['deskripsi_products'] }}</p>
        <p>Kategori Produk : Barang Elektronik</p>
        <p>Stok Produk : Tersedia 3</p>
        <a href="/product" type="button" class="btn btn-primary">Kembali ke Halaman Produk</a>
    </div>

@endsection