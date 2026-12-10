@extends('layouts.app')

@section('title', 'Manage products – Pervformance')

@section('content')
<section class="view">
  <div class="wrap">
    <div class="head"><h2>Products</h2></div>

    <div class="toolbar">
      {{-- Slides: "Creating a Search Form" --}}
      <form class="search" action="/products" method="GET">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name">
        <button class="btn" type="submit">Search</button>
      </form>
      <a class="btn solid" href="/products/create">+ New product</a>
      <form action="/logout" method="POST" class="inline">
        @csrf
        <button class="btn" type="submit">Logout</button>
      </form>
    </div>

    <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Kind</th><th></th></tr></thead>
      <tbody>
        @forelse ($products as $product)
          <tr>
            <td>
              {{-- Slides: "Displaying an Image" --}}
              @if ($product->image)
                <img class="thumb" src="{{ asset('storage/' . $product->image) }}" alt="Product image" width="150">
              @endif
            </td>
            <td>{{ $product->name }}</td>
            <td>{{ ucfirst($product->category) }}</td>
            <td>{{ $product->kind }}</td>
            <td class="acts">
              <a class="btn" href="/products/{{ $product->id }}/edit">Edit</a>
              <form class="inline" action="/products/{{ $product->id }}" method="POST" onsubmit="return confirm('Delete this product?')">
                @csrf
                @method('DELETE')
                <button class="btn danger" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="empty">No products found.</td></tr>
        @endforelse
      </tbody>
    </table>
    </div>

    <div class="pager">{{ $products->links() }}</div>
  </div>
</section>
@endsection