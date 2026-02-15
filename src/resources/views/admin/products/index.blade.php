@extends('layouts.app')
@section('title', '管理：商品一覧')

@section('content')
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between mb-6">
  <div>
    <h1 class="text-2xl font-bold">管理：商品一覧</h1>
    <div class="text-sm text-gray-500 mt-1">
      @if(!empty($q))
        「{{ $q }}」の検索結果：全 {{ $products->total() }} 件
      @else
        全 {{ $products->total() }} 件
      @endif
    </div>
  </div>

  <div class="flex flex-col gap-2 sm:items-end">
    <div class="flex gap-2">
      <a
        href="{{ route('admin.products.create') }}"
        class="rounded-xl bg-gray-900 px-4 py-2 text-white text-sm hover:bg-gray-800"
      >
        + 新規追加
      </a>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="flex gap-2">
      <input
        type="text"
        name="q"
        value="{{ $q ?? '' }}"
        placeholder="商品名・産地で検索"
        class="w-64 max-w-full rounded-xl border px-3 py-2 text-sm"
      >
      <button
        class="rounded-xl border px-4 py-2 text-sm hover:bg-gray-50"
        type="submit"
      >
        検索
      </button>

      @if(!empty($q))
        <a
          href="{{ route('admin.products.index') }}"
          class="rounded-xl border px-4 py-2 text-sm hover:bg-gray-50"
        >
          クリア
        </a>
      @endif
    </form>
  </div>
</div>

  @if (session('status'))
    <div class="mb-4 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm">
      {{ session('status') }}
    </div>
  @endif

  <div class="rounded-2xl border bg-white overflow-hidden">
    <table class="w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="text-left p-3">ID</th>
          <th class="text-left p-3">商品名</th>
          <th class="text-left p-3">価格</th>
          <th class="text-left p-3">産地</th>
          <th class="text-right p-3">操作</th>
        </tr>
      </thead>
      <tbody>
        @foreach($products as $product)
          <tr class="border-t">
            <td class="p-3">{{ $product->id }}</td>
            <td class="p-3 font-medium">{{ $product->name }}</td>
            <td class="p-3">{{ number_format($product->price) }}円</td>
            <td class="p-3">{{ $product->origin }}</td>
            <td class="p-3 text-right whitespace-nowrap">
              <a class="text-blue-600 hover:underline"
                 href="{{ route('admin.products.edit', $product) }}">編集</a>

              <form class="inline"
                    method="POST"
                    action="{{ route('admin.products.destroy', $product) }}"
                    onsubmit="return confirm('削除しますか？');">
                @csrf
                @method('DELETE')
                <button class="text-red-600 hover:underline ml-3" type="submit">削除</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
    <div class="mt-6">
  {{ $products->links() }}
</div>

  </div>
@endsection
