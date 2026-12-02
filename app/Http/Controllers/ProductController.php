<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function interior(Request $request)
    {
        return $this->listing(
            $request,
            'interior',
            'Interior',
            'Turn your cabin into a private lounge. Light, mood, and detail, all dialed in.'
        );
    }

    public function exterior(Request $request)
    {
        return $this->listing(
            $request,
            'exterior',
            'Exterior',
            'Turn heads before the engine even starts. Lighting and details that own every street.'
        );
    }

    private function listing(Request $request, string $category, string $title, string $description)
    {
        $search = trim((string) $request->query('search', ''));

        $products = Product::with('variants')
            ->where('category', $category)
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%'.$search.'%'))
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString(); // keeps ?search=... on the pagination links

        return view('products', [
            'title'       => $title,
            'description' => $description,
            'products'    => $products,
            'search'      => $search,
        ]);
    }
}
