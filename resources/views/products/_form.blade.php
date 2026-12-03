@csrf
<label for="name">Name</label>
<input id="name" type="text" name="name" value="{{ old('name', $product->name ?? '') }}">
@error('name') <p class="err">{{ $message }}</p> @enderror

<div class="two">
  <div>
    <label for="category">Category</label>
    <select id="category" name="category">
      @foreach (['interior', 'exterior'] as $c)
        <option value="{{ $c }}" @selected(old('category', $product->category ?? 'interior') === $c)>{{ ucfirst($c) }}</option>
      @endforeach
    </select>
  </div>
  <div>
    <label for="kind">Kind</label>
    <select id="kind" name="kind">
      @foreach (['proof', 'variants', 'types'] as $k)
        <option value="{{ $k }}" @selected(old('kind', $product->kind ?? 'proof') === $k)>{{ $k }}</option>
      @endforeach
    </select>
  </div>
</div>

<label for="description">Description</label>
<textarea id="description" name="description" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
@error('description') <p class="err">{{ $message }}</p> @enderror

<label class="check"><input type="checkbox" name="requestable" value="1" @checked(old('requestable', $product->requestable ?? false))> Requestable</label>

<label for="image">Image</label>
@if (! empty($product->image))
  <img class="thumb big" src="{{ asset('storage/' . $product->image) }}" alt="Product image">
  <p class="hint">No new image? The existing image is kept.</p>
@endif
{{-- Slides: "Image Upload Form" (the form tag uses enctype="multipart/form-data") --}}
<input id="image" name="image" type="file" accept="image/*">
@error('image') <p class="err">{{ $message }}</p> @enderror