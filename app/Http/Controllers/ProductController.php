<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Listar todos os produtos
     */
    public function index()
    {
        return Product::all();
    }

    /**
     * Criar um novo produto
     */
    public function store(Request $request)
    {
        return Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'quantity' => $request->quantity
        ]);
    }

    /**
     * Mostrar um produto específico
     */
    public function show(Product $product)
    {
        return $product;
    }

    /**
     * Atualizar um produto
     */
    public function update(Request $request, Product $product)
    {
        $product->update($request->all());
        return $product;
    }

    /**
     * Deletar um produto
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['deleted' => true]);
    }
}