@extends('layouts.master')

@section('content')
<div class="card">
    <div class="card-header">
        Update Data Product
    </div>
    <div class="card-body">
        <form action="/product/detail/{{$data -> id_products}}" method="POST">
            @method('PUT')
            @csrf
            <div class="mb-3">
                <label for="nama_products" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" id="nama_products" name="nama_products" value="{{ $data -> nama_products }}" >
                @error('nama_products')
                    <div id="emailhelp" class="form-text text-danger">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="harga_products" class="form-label">Harga Produk</label>
                <input type="number" class="form-control" id="harga_products" name="harga_products" value="{{$data -> harga_products }}" >
                @error('nama_products')
                    <div id="emailhelp" class="form-text text-danger">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="deskripsi_products" class="form-label">Deskripsi Produk</label>
                <textarea class="form-control" id="deskripsi_products" name="deskripsi_products" rows="3">{{$data -> deskripsi_products }}</textarea>
                @error('nama_products')
                    <div id="emailhelp" class="form-text text-danger">{{$message}}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>


@endsection