<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $products = Product::withCount('variants')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%'.$search.'%'))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products', 'search'));
    }

    public function create()
    {
        return view('admin.products.create', ['product' => new Product(['category' => 'interior', 'kind' => 'proof'])]);
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $data['requestable'] = $request->boolean('requestable');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'uploads');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('status', 'Product created.');
    }

    public function edit(Product $product)
    {
        $product->load('variants');

        return view('admin.products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $data['requestable'] = $request->boolean('requestable');
        unset($data['image']);

        $old = $product->image;
        $product->fill($data);

        if ($request->hasFile('image')) {
            $product->image = $request->file('image')->store('products', 'uploads');
        }

        $product->save();

        // Only remove the old file after the new one is saved.
        if ($request->hasFile('image')) {
            Product::forgetUploaded($old);
        }

        return redirect()->route('admin.products.index')->with('status', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        // Deleting the database row does not delete the files, so remove them first.
        foreach ($product->variants as $variant) {
            $variant::forgetUploaded($variant->image);
        }
        Product::forgetUploaded($product->image);

        $product->delete(); // variants are removed by the cascade in the migration

        return redirect()->route('admin.products.index')->with('status', 'Product deleted.');
    }
}
