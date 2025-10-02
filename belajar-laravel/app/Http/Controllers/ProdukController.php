<?php

namespace App\Http\Controllers;

use App\Models\product;
use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    public function index(Request $request){
        $data_toko = [
            'nama_toko' => 'Laravel Store',
            'alamat_toko' => 'Jl. Laravel No. 123, Jakarta',
            'tipe_toko' => 'Ruko'];
        
        $search = $request -> keyword;

        $data_product = product::when($search, function($query, $search){
            return $query -> where('nama_products', 'like', '%' . $search . '%');
        })
            ->get(); // query untuk mengambil semua data dari tabel produk
        // $querybuilder = DB::table('tb_products')->get(); // query builder untuk mengambil semua data dari tabel produk
        return view('pages.product.show', [
            'data_toko' => $data_toko, 
            'data_product' => $data_product]);
    }

    public function create(){
        return view('pages.product.add');
    }

    public function store(Request $request){
        $request -> validate([
            'nama_products' => 'required',
            'harga_products' => 'required',
            'deskripsi_products' => 'required',
        ],
        [
            'nama_products.required' => 'Nama produk wajib diisi',
            'nama_products.min' => 'Nama produk minimal 8 karakter',
            'nama_products.max' => 'Nama produk maksimal 12  karakter',
            'harga_products.required' => 'Harga produk wajib diisi',
            'deskripsi_products.required' => 'Deskripsi produk wajib diisi',
        ]);

    // simpan data ke tb_products
    // DB::table('tb_products')->create([
    // Query tambah data
    product::create([
        'nama_products' => $request -> input('nama_products'),
        'harga_products' => $request -> input('harga_products'),
        'deskripsi_products' => $request -> input('deskripsi_products'),
        'kategori_id' => '1'
    ]);

        // Setelah tambah data berhasil, redirect ke halaman produk
        return redirect('/product') -> with('pesan', 'Data berhasil disimpan');
    
    }

    public function show($id){
        //query untuk mengambil 1 data dari tabel produk berdasarkan id
        // elequent
        $data = product::findOrfail($id);
        
        // query builder
        // $data = DB::table('tb_products')->where('id_products', $id)->first();
        return view('pages.product.detail', ['product' => $data]);
    
    }

    public function edit($id){
        //query untuk mengambil 1 data dari tabel produk berdasarkan id
        // elequent
        $data = product::findOrfail($id);
        return view('pages.product.edit', ['data' => $data]);
    
    }

    public function update($id, Request $request){
        $request -> validate([
            'nama_products' => 'required',
            'harga_products' => 'required',
            'deskripsi_products' => 'required',
        ],
        [
            'nama_products.required' => 'Nama produk wajib diisi',
            'nama_products.min' => 'Nama produk minimal 8 karakter',
            'nama_products.max' => 'Nama produk maksimal 12  karakter',
            'harga_products.required' => 'Harga produk wajib diisi',
            'deskripsi_products.required' => 'Deskripsi produk wajib diisi',
        ]);      
    
        // Query simpan data untuk update data
        product::where('id_products', $id) -> update([
            'nama_products' => $request -> input('nama_products'),
            'harga_products' => $request -> input('harga_products'),
            'deskripsi_products' => $request -> input('deskripsi_products'),
            'kategori_id' => '1'
        ]);
        
        // Setelah update data berhasil, redirect ke halaman produk
        return redirect('/product') -> with('pesan', 'Data berhasil diupdate');
    }

    public function destroy($id){
        product::findOrfail($id) -> delete();
        return redirect('/product') -> with('pesan', 'Data berhasil dihapus');
    }
}