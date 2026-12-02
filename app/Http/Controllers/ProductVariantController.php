<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductVariantRequest;
use App\Http\Requests\UpdateProductVariantRequest;
use App\Models\Product;
use App\Models\ProductVariant;

class ProductVariantController extends Controller
{
    public function store(StoreProductVariantRequest $request, Product $product)
    {
        $data = ['name' => $request->validated('name')];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'uploads');
        }

        $product->variants()->create($data);

        return redirect()->route('admin.products.edit', $product)->with('status', 'Variant added.');
    }

    public function update(UpdateProductVariantRequest $request, Product $product, ProductVariant $variant)
    {
        abort_unless($variant->product_id === $product->id, 404);

        $old = $variant->image;
        $variant->name = $request->validated('name');

        if ($request->hasFile('image')) {
            $variant->image = $request->file('image')->store('products', 'uploads');
        }

        $variant->save();

        if ($request->hasFile('image')) {
            ProductVariant::forgetUploaded($old);
        }

        return redirect()->route('admin.products.edit', $product)->with('status', 'Variant updated.');
    }

    public function destroy(Product $product, ProductVariant $variant)
    {
        abort_unless($variant->product_id === $product->id, 404);

        ProductVariant::forgetUploaded($variant->image);
        $variant->delete();

        return redirect()->route('admin.products.edit', $product)->with('status', 'Variant deleted.');
    }
}
