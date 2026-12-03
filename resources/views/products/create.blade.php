@extends('layouts.app')

@section('title', 'New product – Pervformance')

@section('content')
<section class="view">
  <div class="wrap">
    <div class="head"><h2>New product</h2></div>
    <form class="form" action="/products" method="POST" enctype="multipart/form-data">
      @include('products._form')
      <div class="actions">
        <button class="btn solid" type="submit">Save</button>
        <a class="btn" href="/products">Cancel</a>
      </div>
    </form>
  </div>
</section>
@endsection