@extends('layouts.master')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <h1>Halaman Product</h1>
            <p>Selamat datang di halaman product</p>
        </div>
    </div>


<a href="/product/create" type="button" class="btn btn-primary col-md-1.4 mb-3">Tambah Product</a>   

<div class = "alert alert-primary">
  <b>Nama Toko :</b> {{ $data_toko['nama_toko'] }}
  <br>
  <b>Alamat Toko :</b> {{ $data_toko['alamat_toko'] }}
  <br>
  <b>Tipe Toko :</b> {{ $data_toko['tipe_toko'] }}    
</div>

@if (session('pesan'))
    <div class="alert alert-primary">{{session('pesan')}}</div>
@endif


<div class="card">
  <div class="card-header">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <h5 class="mb-0">Daftar Product</h5>

      <div class="d-flex align-items-center gap-2">
        @if (request('keyword'))
          <a href="{{ url('/product') }}" class="btn btn-outline-primary">Reset Filter</a>
        @endif

        <form class="input-group" action="{{ url('/product') }}" method="GET" style="width:320px;">
          <input
            type="text"
            class="form-control"
            name="keyword"
            placeholder="Cari data product"
            value="{{ request('keyword') }}"
          >
          <button class="btn btn-success" type="submit">Cari Data</button>
        </form>
      </div>
    </div>
  </div>


  <div class="card">
    <table class="table table-striped table-bordered align-middle">
  <thead>
    <tr>
        <th scope="col">No</th>
        <th scope="col">Nama Produk</th>
        <th scope="col">Harga</th>
        <th scope="col">Deskripsi Produk</th>
        <th scope="col" class="text-center" style="width:230px">Aksi</th>
      </tr>
    </thead>
    <tbody>

      @forelse ( $data_product as $item)
             <tr>
        <th scope="row">{{$loop -> iteration}}</th>
        <td>{{$item -> nama_products}}</td>
        <td>{{$item -> harga_products}}</td>
        <td>{{$item -> deskripsi_products}}</td>
        <td>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#hapus{{$item -> id_products }}">
            Hapus
            </button> 
            <a href="/product/edit/{{$item -> id_products}}" class="btn btn-warning">Edit</a>
            <a href="/product/detail/{{$item -> id_products}}" type="button" class="btn btn-info">Detail</a>
        </td>
      </tr>
      @empty
        <tr>
         <td colspan="5" align="center">Data yang anda cari tidak ada</td> 
        </tr>  
      @endforelse
    </tbody>
  </table>
</div>

<!-- Modal -->
@foreach ($data_product as $item)

<div class="modal fade" id="hapus{{$item -> id_products}}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="/product/delete/{{$item -> id_products}}" method="POST" class="modal-content">
      @csrf
      @method('DELETE')
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Konfirmasi Hapus Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        {{$item -> nama_products}} Akan Dihapus, Apakah Anda Yakin?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger">Hapus Data</button>
      </div>
    </form>
  </div>
</div>

@endforeach




@endsection