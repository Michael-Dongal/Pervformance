<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductVariantController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|max:2048',
        ]);
        $data['image'] = $request->file('image')
            ->store('products', 'public');
        $product->variants()->create($data);

        return redirect('/products/' . $product->id . '/edit');
    }

    public function update(Request $request, Product $product, ProductVariant $variant)
    {
        abort_unless($variant->product_id === $product->id, 404);

        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);
        $variant->name = $request->input('name');

        if ($request->hasFile('image')) {
            $old = $variant->image;
            $variant->image = $request->file('image')
                ->store('products', 'public');
            $variant->save();
            if ($old) Storage::disk('public')->delete($old);
        }
        $variant->save();

        return redirect('/products/' . $product->id . '/edit');
    }

    public function destroy(Product $product, ProductVariant $variant)
    {
        abort_unless($variant->product_id === $product->id, 404);

        if ($variant->image) {
            Storage::disk('public')->delete($variant->image);
        }
        $variant->delete();

        return redirect('/products/' . $product->id . '/edit');
    }
}