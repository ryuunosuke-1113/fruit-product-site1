@extends('layouts.app')
@section('title', '商品追加')

@section('content')
  <h1 class="text-2xl font-bold mb-6">商品追加</h1>

  <div class="rounded-2xl border bg-white p-6">
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">

      @csrf
      @include('admin.products._form')
    </form>
  </div>
@endsection
