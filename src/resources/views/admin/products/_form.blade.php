@php
  $product = $product ?? null;
@endphp
{{-- 画像（現在の表示 + アップロード） --}}
<div>
  <label class="text-sm font-medium">画像</label>

  <div class="mt-2 flex items-center gap-4">
    <div class="h-24 w-32 overflow-hidden rounded-xl border bg-gray-100">
      <img src="{{ $product?->image_url ?? asset('images/noimage.png') }}"
           alt="preview"
           class="h-full w-full object-cover">
    </div>

    <div class="flex-1">
      <input type="file" name="image" accept="image/*"
             class="block w-full text-sm">
      <p class="mt-1 text-xs text-gray-500">
        JPG/PNG/WebP（2MBまで）
      </p>
      @error('image') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror

      @if(($product?->image_path))
        <label class="mt-3 flex items-center gap-2 text-sm">
          <input type="checkbox" name="remove_image" value="1">
          画像を削除する
        </label>
      @endif
    </div>
  </div>
</div>


<div class="grid gap-4">
  <div>
    <label class="text-sm font-medium">商品名</label>
    <input
      type="text"
      name="name"
      value="{{ old('name', $product->name ?? '') }}"
      class="mt-1 w-full rounded-xl border px-3 py-2"
      required
    >
    @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
  </div>

  <div>
    <label class="text-sm font-medium">価格</label>
    <input
      type="number"
      name="price"
      value="{{ old('price', $product->price ?? '') }}"
      class="mt-1 w-full rounded-xl border px-3 py-2"
      required
      min="0"
    >
    @error('price') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
  </div>

  <div>
    <label class="text-sm font-medium">産地</label>
    <input
      type="text"
      name="origin"
      value="{{ old('origin', $product->origin ?? '') }}"
      class="mt-1 w-full rounded-xl border px-3 py-2"
      required
    >
    @error('origin') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
  </div>

  <div>
    <label class="text-sm font-medium">説明</label>
    <textarea
      name="description"
      rows="4"
      class="mt-1 w-full rounded-xl border px-3 py-2"
    >{{ old('description', $product->description ?? '') }}</textarea>
    @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
  </div>

  <div class="flex gap-3">
    <button
      type="submit"
      class="rounded-xl bg-gray-900 px-4 py-2 text-white text-sm hover:bg-gray-800"
    >
      保存
    </button>

    <a
      href="{{ route('admin.products.index') }}"
      class="rounded-xl border px-4 py-2 text-sm hover:bg-gray-50"
    >
      戻る
    </a>
  </div>
</div>
