@extends('layouts.app')

@section('title', 'フルーツ一覧')

@section('content')
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between mb-6">
  <div>
    <h1 class="text-2xl font-bold">フルーツ一覧</h1>
    <p class="text-sm text-gray-600 mt-1">旬のフルーツをチェックしよう。</p>
  </div>

  <div class="flex flex-col gap-2 sm:items-end">
    <form method="GET" action="{{ url('/') }}" class="flex gap-2">
      <input
        type="text"
        name="q"
        value="{{ $q ?? '' }}"
        placeholder="商品名・産地で検索"
        class="w-64 max-w-full rounded-xl border px-3 py-2 text-sm"
      >
      <button
        class="rounded-xl bg-gray-900 px-4 py-2 text-white text-sm hover:bg-gray-800"
        type="submit"
      >
        検索
      </button>

      @if(!empty($q))
        <a
          href="{{ url('/') }}"
          class="rounded-xl border px-4 py-2 text-sm hover:bg-gray-50"
        >
          クリア
        </a>
      @endif
    </form>

    <div class="text-sm text-gray-500">
      @if(!empty($q))
        「{{ $q }}」の検索結果：全 {{ $products->total() }} 件
      @else
        全 {{ $products->total() }} 件
      @endif
    </div>
  </div>
</div>

  <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($products as $product)
      <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
<div class="aspect-[4/3] bg-gray-100 overflow-hidden">
  <img src="{{ $product->image_url }}"
       alt="{{ $product->name }}"
       class="h-full w-full object-cover">
</div>

        <div class="p-4">
          <div class="flex items-start justify-between gap-3">
            <h2 class="font-bold text-lg">
              {{ $product->name }}
            </h2>
            <div class="font-semibold whitespace-nowrap">
              {{ number_format($product->price) }}円
            </div>
          </div>

          <div class="text-sm text-gray-600 mt-1">
            {{ $product->origin }}
          </div>

          @if ($product->description)
            <p class="text-sm text-gray-700 mt-3 line-clamp-2">
              {{ $product->description }}
            </p>
          @endif

          <div class="mt-4">
            <a
              href="{{ route('products.show', $product) }}"
              class="inline-flex items-center justify-center w-full rounded-xl bg-gray-900 px-4 py-2 text-white text-sm hover:bg-gray-800"
            >
              詳細を見る
            </a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  <div class="mt-8">
  {{ $products->links() }}
</div>
@endsection
