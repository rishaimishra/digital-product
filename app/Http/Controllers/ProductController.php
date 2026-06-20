<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // Display listing page
    public function index()
    {
        $data = Product::where('status', '!=', 'D')
                       ->orderBy('id', 'desc')
                       ->get();
        return view('product.manage', compact('data'));
    }

    // Show add form
    public function add()
    {
        return view('product.add');
    }

    // Insert product
    public function insert(Request $request)
    {
        $request->validate([
            'product_name' => 'required',
            'product_description' => 'required',
            'product_price' => 'required|numeric',
            'important_link' => 'nullable|url',
        ]);

        $product = new Product();
        $product->product_name = $request->product_name;
        
        // Compute unique slug
        $slug = $request->slug ? \Illuminate\Support\Str::slug($request->slug) : \Illuminate\Support\Str::slug($request->product_name);
        $count = Product::where('slug', 'like', $slug.'%')->count();
        $product->slug = $count ? "{$slug}-{$count}" : $slug;

        $product->product_description = $request->product_description;
        $product->product_price = $request->product_price;
        $product->important_link = $request->important_link;
        $product->status = 'A';

        // Save image like your testimonial module
        if ($request->image) {
            $image = $request->image;
            $filename = time() . '-' . rand(1000, 9999) . '.' . $image->getClientOriginalExtension();
            $image->move("storage/app/public/product", $filename);
            $product->product_image = $filename;
        }

        // Save attachment
        if ($request->attachment) {
            $attachment = $request->attachment;
            $filename = time() . '-' . rand(1000, 9999) . '.' . $attachment->getClientOriginalExtension();
            $attachment->move("storage/app/public/product", $filename);
            $product->attachment = $filename;
        }

        $product->save();

        return redirect()->route('manage.product')
                         ->with('success', 'Product added successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $data = Product::where('id', $id)->where('status', '!=', 'D')->first();
        
        if (!$data) {
            return redirect()->route('manage.product')
                             ->with('error', 'Product not found!');
        }
        
        return view('product.edit', compact('data'));
    }

    // Update product
    public function update(Request $request, $id)
    {
        $request->validate([
            'product_name' => 'required',
            'product_description' => 'required',
            'product_price' => 'required|numeric',
            'important_link' => 'nullable|url',
        ]);

        $product = Product::where('id', $id)->where('status', '!=', 'D')->first();
        
        if (!$product) {
            return redirect()->route('manage.product')
                             ->with('error', 'Product not found!');
        }

        $product->product_name = $request->product_name;

        // Compute unique slug if it changes or doesn't exist
        $newSlug = $request->slug ? \Illuminate\Support\Str::slug($request->slug) : \Illuminate\Support\Str::slug($request->product_name);
        if ($product->slug !== $newSlug) {
            $count = Product::where('slug', 'like', $newSlug.'%')->where('id', '!=', $id)->count();
            $product->slug = $count ? "{$newSlug}-{$count}" : $newSlug;
        }

        $product->product_description = $request->product_description;
        $product->product_price = $request->product_price;
        $product->important_link = $request->important_link;

        // Save image like your testimonial module
        if ($request->image) {
            // Delete old image if exists
            if ($product->product_image && file_exists("storage/app/public/product/" . $product->product_image)) {
                unlink("storage/app/public/product/" . $product->product_image);
            }
            
            $image = $request->image;
            $filename = time() . '-' . rand(1000, 9999) . '.' . $image->getClientOriginalExtension();
            $image->move("storage/app/public/product", $filename);
            $product->product_image = $filename;
        }

        // Save attachment
        if ($request->attachment) {
            // Delete old attachment if exists
            if ($product->attachment && file_exists("storage/app/public/product/" . $product->attachment)) {
                unlink("storage/app/public/product/" . $product->attachment);
            }
            
            $attachment = $request->attachment;
            $filename = time() . '-' . rand(1000, 9999) . '.' . $attachment->getClientOriginalExtension();
            $attachment->move("storage/app/public/product", $filename);
            $product->attachment = $filename;
        }

        $product->save();

        return redirect()->route('manage.product')
                         ->with('success', 'Product updated successfully!');
    }

    // Soft delete product (status = D)
    public function delete($id)
    {
        $product = Product::find($id);
        
        if ($product) {
            $product->status = 'D';
            $product->save();
            
            return redirect()->route('manage.product')
                             ->with('success', 'Product deleted successfully!');
        }
        
        return redirect()->route('manage.product')
                         ->with('error', 'Product not found!');
    }

    // Change status (A/I)
    public function changeStatus($id)
    {
        $product = Product::find($id);
        
        if ($product && $product->status != 'D') {
            $product->status = ($product->status == 'A') ? 'I' : 'A';
            $product->save();
            
            $statusText = ($product->status == 'A') ? 'activated' : 'inactivated';
            return redirect()->route('manage.product')
                             ->with('success', "Product {$statusText} successfully!");
        }
        
        return redirect()->route('manage.product')
                         ->with('error', 'Product not found!');
    }
}