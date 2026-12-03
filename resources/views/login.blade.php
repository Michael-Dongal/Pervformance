@extends('layouts.app')

@section('title', 'Login – Pervformance')

@section('content')
<section class="view">
  <div class="wrap">
    <div class="head"><h2>Login</h2><p>Admin access only. Visitors can browse the site without logging in.</p></div>

    {{-- Slides: "Creating a Login Form" --}}
    <form class="form narrow" action="/login" method="POST">
      @csrf
      <label for="email">Email</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}">
      <label for="password">Password</label>
      <input id="password" type="password" name="password">
      @error('email') <p class="err">{{ $message }}</p> @enderror
      <button class="btn solid" type="submit">Login</button>
    </form>
  </div>
</section>
@endsection