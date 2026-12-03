@extends('layouts.app')

@section('title', 'Edit product – Pervformance')

@section('content')
<section class="view">
  <div class="wrap">
    <div class="head"><h2>Edit product</h2></div>

    <form class="form" action="/products/{{ $product->id }}" method="POST" enctype="multipart/form-data">
      @method('PUT')
      @include('products._form')
      <div class="actions">
        <button class="btn solid" type="submit">Save changes</button>
        <a class="btn" href="/products">Back</a>
      </div>
    </form>

    <h3 class="sect">Variants</h3>
    <p class="hint">Used by products whose kind is “variants” (the style picker on the public page).</p>

    <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Image</th><th>Name / replace image</th><th></th></tr></thead>
      <tbody>
        @forelse ($product->variants as $variant)
          <tr>
            <td>@if ($variant->image)<img class="thumb" src="{{ asset('storage/' . $variant->image) }}" alt="{{ $variant->name }}">@endif</td>
            <td>
              <form class="inline" id="vu-{{ $variant->id }}" action="/products/{{ $product->id }}/variants/{{ $variant->id }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="text" name="name" value="{{ $variant->name }}">
                <input type="file" name="image" accept="image/*">
              </form>
            </td>
            <td class="acts">
              <button class="btn" type="submit" form="vu-{{ $variant->id }}">Save</button>
              <form class="inline" action="/products/{{ $product->id }}/variants/{{ $variant->id }}" method="POST" onsubmit="return confirm('Delete this variant?')">
                @csrf
                @method('DELETE')
                <button class="btn danger" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="3" class="empty">No variants yet.</td></tr>
        @endforelse
      </tbody>
    </table>
    </div>

    <form class="form" action="/products/{{ $product->id }}/variants" method="POST" enctype="multipart/form-data">
      @csrf
      <h3 class="sect">Add a variant</h3>
      <label for="vname">Name</label>
      <input id="vname" type="text" name="name">
      <label for="vimage">Image</label>
      <input id="vimage" name="image" type="file" accept="image/*">
      @if ($errors->has('name') || $errors->has('image'))
        <p class="err">{{ $errors->first('name') ?: $errors->first('image') }}</p>
      @endif
      <div class="actions"><button class="btn solid" type="submit">Add variant</button></div>
    </form>
  </div>
</section>
@endsection