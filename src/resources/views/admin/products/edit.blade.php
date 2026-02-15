@extends('layouts.app')
@section('title', '商品編集')

@section('content')
  <h1 class="text-2xl font-bold mb-6">商品編集</h1>

  <div class="rounded-2xl border bg-white p-6">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">

      @csrf
      @method('PUT')
      @include('admin.products._form', ['product' => $product])
    </form>
  </div>
@endsection
