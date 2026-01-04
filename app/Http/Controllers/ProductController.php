<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    // getProduct
    public function index()
    {
        $products = Product::all();

        if ($products->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'Data Produk Kosong',
            ], 404);
        }

        return response()->json([
            "success" => true,
            "message" => "Data Produk Ada",
            "data" => $products
        ], 200);
    }
    // end getProduct

    // tambah product
    public function tambahProduct(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:100',
        'description' => 'required|string|max:100',
        'category' => 'required|string|max:100',
        'foto' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'price' => 'required|numeric',
        'stock' => 'required|integer',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'data' => $validator->errors()
        ], 400);
    }

    $image = $request->file('foto');
    $image->store('products', 'public');

    $product = Product::create([
        'name' => $request->name,
        'description' => $request->description,
        'category' => $request->category,
        'foto' => $image->hashName(),
        'price' => $request->price,
        'stock' => $request->stock,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Data Produk Berhasil Ditambahkan',
        'data' => $product
    ], 200);
}
    // end tambah product

    // detail product
    public function detailProduct($id)
    {
        $product = Product::find($id);

        if ($product) {
            return response()->json([
                'success' => true,
                'message' => 'Data Produk Ada',
                'data' => $product
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Data Produk Tidak Ditemukan',
            ], 404);
        }
    }
    // end detail product

    // edit product
    public function editProduct(Request $request, string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Data Produk Tidak Ditemukan',
            ], 404);
        }

        $product->update($request->all());

        return response()->json([
            "success" => true,
            "message" => "Data Produk Berhasil Diupdate",
            "data" => $product
        ],200);
    }
    // end edit product

    // delete product
    public function hapusProduct($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Data Produk Tidak Ditemukan',
            ], 404);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data Produk Berhasil Dihapus',
        ],200);
    }
    // end delete product
}
