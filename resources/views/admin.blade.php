@extends('layouts.app')

@section('title', 'Admin – Pervformance')

@section('content')
<section class="view">
  <div class="wrap">
    <div class="head"><h2>Admin</h2><p>Only users with the role “admin” can see this page.</p></div>
    <p><a class="btn solid" href="/products">Manage products</a></p>
  </div>
</section>
@endsection