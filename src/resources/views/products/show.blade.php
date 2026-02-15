
@extends('layouts.app')

@section('title', $product->name)

@section('content')
  <div class="mb-6">
    <a href="/" class="text-sm text-gray-600 hover:underline">← 一覧に戻る</a>
  </div>

  <div class="grid gap-6 lg:grid-cols-2">
    <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
<div class="aspect-[4/3] bg-gray-100 overflow-hidden">
  <img src="{{ $product->image_url }}"
       alt="{{ $product->name }}"
       class="h-full w-full object-cover">
</div>
    </div>

    <div class="rounded-2xl border bg-white shadow-sm p-6">
      <div class="flex items-start justify-between gap-4">
        <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
        <div class="text-xl font-semibold whitespace-nowrap">
          {{ number_format($product->price) }}円
        </div>
      </div>

      <div class="mt-2 text-gray-600">{{ $product->origin }}</div>

      @if($product->description)
        <div class="mt-5">
          <h2 class="font-semibold mb-2">説明</h2>
          <p class="text-gray-800 leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
        </div>
      @endif
    </div>
  </div>
@endsection

