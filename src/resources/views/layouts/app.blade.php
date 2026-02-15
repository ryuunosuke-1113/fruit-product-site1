<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'フルーツ図鑑')</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">
  <header class="border-b bg-white">
    <div class="mx-auto max-w-6xl px-4 py-4 flex items-center justify-between">
      <a href="{{ url('/') }}" class="text-xl font-bold">🍎 フルーツ図鑑</a>

      <div class="flex items-center gap-3">
        @php $isAdmin = request()->is('admin*'); @endphp

        @if($isAdmin)
          <a href="{{ url('/') }}"
             class="inline-flex items-center rounded-xl border px-3 py-1.5 text-sm hover:bg-gray-50">
            ← 通常画面へ
          </a>
        @else
          <a href="{{ route('admin.products.index') }}"
             class="inline-flex items-center rounded-xl border px-3 py-1.5 text-sm hover:bg-gray-50">
            管理画面へ →
          </a>
        @endif

        <div class="text-sm text-gray-500 hidden sm:block">Laravel × Docker</div>
      </div>
    </div>
  </header>

  <main class="mx-auto max-w-6xl px-4 py-8">
    @yield('content')
  </main>

  <footer class="border-t bg-white">
    <div class="mx-auto max-w-6xl px-4 py-6 text-sm text-gray-500">
      © {{ date('Y') }} Fruit Site
    </div>
  </footer>
</body>
</html>
