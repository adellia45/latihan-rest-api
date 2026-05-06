<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator; //panggil validator untuk menvalidasi inputan
use App\Models\Products; //panggil model Products.php

class ProductsController extends Controller
{
    //menambahkan data ke database
    public function store(Request $request) {
        //menvalidasi inputan
        $validator = Validator::make($request->all(),[
            'products_name' => 'required|max:50',
            'products_type' => 'required|in:snack,drink,fruit,make-up',
            'products_price' => 'required|numeric',
            'expired_at' => 'required|date'
        ]);
        //kondisi apabila inputan yang diinginkan tidak sesuai
        if($validator->fails()) {
            //response json akan dikirim jika ada inputan yang salah
            return response()->json($validator->messages())->setStatusCode(422);
        }
        $payload = $validator->validated();
        //masukkan inputan yang benar ke database (table product)
        Products::create([
            'products_name' => $payload['products_name'],
            'products_type' => $payload['products_type'],
            'products_price' => $payload['products_price'],
            'expired_at' => $payload['expired_at']
        ]);
        //response json akan dikirim jika inputan benar
        return response()->json([
            'msg' => 'Data produk berhasil disimpan'
        ],201);
    }

    function showAll(){

        //panggil semua data produk dari tabel products
        $products = Products::all();

        //kirim response json
        return response()->json([
            'msg' => 'Data produk keseluruhan',
            'data' => $products
        ], 200);
    }

    function showById($id){
        //mencari data berdasarkan ID produk
        $products = Products::where('id', $id)->first();

        //kondisi apabila data dengan ID ada
        if($products) {

        //response ketika data ada
        return response()->json([
            'msg' => 'Data produk dengan ID: '.$id,
            'data' => $products
        ],200);

        }
        //response ketika data tidak ada
        return response()->json([
            'msg' => 'Data produk dengan ID: '.$id.' tidak ditemukan',
        ],404);
    }

    public function showByName($products_name){

    //cari data berdasarkan nama produk yang mirip
    $products = Products::where('products_name','LIKE','%'.$products_name.'%')->get();

    //apabila data produk ada
    if($products->count() > 0) {

        return response()->json([
            'msg' => 'Data produk dengan nama yang mirip: '.$products_name,
            'data' => $products,
        ],200);
    }

    //response ketika data tidak ada 
    return response()->json([
        'msg' => 'Data produk dengan nama yang mirip '.$products_name.' tidak ditemukan',
    ],404);
}
public function update (Request $request,$id) {
    //menvalidasi inputan 
    $validator = Validator::make($request->all(),[
        'products_name' => 'required|max:50',
        'products_type' => 'required|in:snack,drink,fruit,make-up',
        'products_price' => 'required|numeric',
        'expired_at' => 'required|date'
    ]);
    
    if($validator->fails()) {
        //response json akan dikirim jika ada inputan yang salah
        return response()->json($validator->messages())->setStatusCode(422);
    }

     $payload = $validator->validated();
        //sunting inputan yang benar ke database (table products)
        Products::where('id',$id)->update([
            'products_name' => $payload['products_name'],
            'products_type' => $payload['products_type'],
            'products_price' => $payload['products_price'],
            'expired_at' => $payload['expired_at']
        ]);

        return response()->json([
            'msg' => 'Data produk berhasl diubah'
        ],201);
}

public function delete($id) {
    $products = Products::where('id',$id)->get();

    if($products) {
        Products::where('id',$id)->delete();

        //response json akan dikirim
        return response()->json([
            'msg' => 'Data produk dengan ID: '.$id.' berhasil dihapus'
        ],200);
    }
    //response json akan jika ID tidak ada

    return response()->json([
        'msg' => 'Data produk dengan ID: '.$id.' tidak ditemukan'
    ],404);
}
}
    