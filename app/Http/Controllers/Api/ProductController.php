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
        
    }

   
    public function show(string $id)
    {
        
    }

    
    public function update(Request $request, string $id)
    {
        
    }

    
    public function destroy(string $id)
    {
        
    }
}
