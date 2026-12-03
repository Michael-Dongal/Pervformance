@extends('layouts.app')

@section('title', 'Dashboard – Pervformance')

@section('content')
<section class="view">
  <div class="wrap">
    <div class="head">
      <h2>Dashboard</h2>
      {{-- Slides: "Accessing the Logged-in User" --}}
      @auth
        <p>Welcome, {{ auth()->user()->name }}</p>
      @endauth
    </div>

    @if (auth()->user()->role === 'admin')
      <p><a class="btn" href="/products">Manage products</a> <a class="btn" href="/admin">Admin page</a></p>
    @endif

    {{-- Slides: "Logging Out" --}}
    <form action="/logout" method="POST">
      @csrf
      <button class="btn" type="submit">Logout</button>
    </form>
  </div>
</section>
@endsection