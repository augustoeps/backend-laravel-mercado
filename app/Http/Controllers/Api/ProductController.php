<?php

namespace App\Http\Controllers\Api;
use App\Http\Resources\ProductResource;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    
    public function index()
    {
        $products = Product::all();
        return ProductResource::collection($products)->resolve(); // resolve hace que sea un array que devuelva y no un object
                                                                    //asi el front lo recibi mas facil
    }

    
    public function store(Request $request)
    {
        //validar datos

        $validated = $request->validate([

            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'category' => 'nullable|string',
            'image' => 'required|string|max:255'
            

        ]);

        $product = Product::create($validated);

        return response()->json($product,201);
        
    }

   
    public function show(string $id)
    {
        
    }

    
    public function update(Request $request, string $id)
    {

        $product = Product::findOrFail($id);
        $product->stock = $request->input('stock', $product->stock); 
        $product->save();

        return response()->json($product);
        
    }

    
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        if (!$product) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        $product->delete();

        return response()->json(['message' => 'Producto eliminado con éxito']);

        
    }
}
