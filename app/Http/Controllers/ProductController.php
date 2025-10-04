<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(3);

        return view('Products.index', compact('products'));
    }
    public function create()
    {
        return view('Products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'image' => 'required|mimes:jpeg,png,jpg,gif|max:1000'
        ]);
        //upload Image
        // dd($request->all());
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('products'), $imageName);
        $product = new Product;
        $product->name = $request->name;
        $product->description = $request->description;
        $product->image = $imageName;

        $product->save();
        return back()->withSuccess("Product created...");
    }
    public function edit($id)
    {
        $product = Product::where('id', $id)->first();
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'image' => 'nullable|mimes:jpeg,png,jpg,gif|max:1000'
        ]);
        $product = Product::where('id', $id)->first();
        if (isset($request->image)) {
            //upload Image
            // dd($request->all());
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('products'), $imageName);
            $product->image = $imageName;
        }

        $product->name = $request->name;
        $product->description = $request->description;

        $product->save();
        return redirect()->route('products.index')->with('success', 'Product Updated Successfully!');
    }
    public function destroy($id)
    {
        $product = product::where('id', $id)->first();
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product Delete Successfully!');
    }
    public function show($id)
{
    $product = Product::findOrFail($id);
    return view('products.show', compact('product'));
}

public function search(Request $request){
$products = Product::where('name','like',"%$request->search%")->get();
return view('products.index',['products'=>$products,'search'=>$request->search]);
}

}
