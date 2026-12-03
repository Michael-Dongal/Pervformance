<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /* ---------- Public pages: searching + pagination ---------- */

    public function interior(Request $request)
    {
        return $this->publicList($request, 'interior', 'Interior',
            'Turn your cabin into a private lounge. Light, mood, and detail, all dialed in.');
    }

    public function exterior(Request $request)
    {
        return $this->publicList($request, 'exterior', 'Exterior',
            'Turn heads before the engine even starts. Lighting and details that own every street.');
    }

    private function publicList(Request $request, string $category, string $title, string $description)
    {
        // Slides: "Searching with Pagination"
        $search = $request->query('search', '');
        $products = Product::with('variants')
            ->where('category', $category)
            ->where('name', 'like', '%' . $search . '%')
            ->orderBy('id')->paginate(6)->withQueryString();

        return view('products', compact('products', 'title', 'description'));
    }

    /* ---------- Admin CRUD (routes: Route::resource('products', ...)) ---------- */

    // Slides: "Searching with Pagination"
    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $products = Product::where('name', 'like', '%' . $search . '%')
            ->orderBy('id')->paginate(10)->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    // Slides: "Validation in store()" + "Inserting an Image"
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:interior,exterior',
            'kind' => 'required|in:proof,variants,types',
            'description' => 'required|string',
            'image' => 'required|image|max:2048',
            ], 
            
        $this->messages());
        $data['requestable'] = $request->boolean('requestable');
        $data['image'] = $request->file('image')
            ->store('products', 'public');
        Product::create($data);

        return redirect('/products');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // Slides: "Validation in update()" + "Updating an Image"
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:interior,exterior',
            'kind' => 'required|in:proof,variants,types',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ], $this->messages());
        $product->update([
            'name' => $data['name'],
            'category' => $data['category'],
            'kind' => $data['kind'],
            'description' => $data['description'],
            'requestable' => $request->boolean('requestable'),
        ]);

        if ($request->hasFile('image')) {
            $old = $product->image;
            $product->image = $request->file('image')
                ->store('products', 'public');
            $product->save();
            if ($old) Storage::disk('public')->delete($old);
        }

        return redirect('/products');
    }

    // Slides: "Deleting an Image"
    public function destroy(Product $product)
    {
        foreach ($product->variants as $variant) {
            if ($variant->image) {
                Storage::disk('public')->delete($variant->image);
            }
        }
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect('/products');
    }

    // Slides: "Custom Error Messages" (second argument of validate())
    private function messages(): array
    {
        return [
            'name.required' => 'Enter a product name.',
            'description.required' => 'Enter a short description.',
            'image.required' => 'Choose an image to upload.',
            'image.image' => 'The file must be a JPG, PNG or WebP image (HEIC is not supported).',
            'image.max' => 'The image may not be larger than 2 MB.',
        ];
    }
}