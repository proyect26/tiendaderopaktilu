<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Panel admin | Katylu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background: linear-gradient(135deg, #111827 0%, #1f2937 100%); }
    </style>
</head>
<body class="min-h-screen text-slate-100">
    <header class="border-b border-white/10 bg-black/20 backdrop-blur">
        <div class="mx-auto max-w-7xl px-4 py-5 flex items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.35em] text-amber-300">Katylu</p>
                <h1 class="text-2xl font-extrabold">Panel de administración</h1>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="rounded-2xl border border-white/15 px-4 py-2 text-sm font-semibold text-white/90">Ir a la tienda</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-2xl bg-white px-4 py-2 text-sm font-semibold text-slate-900">Salir</button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 space-y-8">
        @if (session('status'))
            <div class="rounded-2xl border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-2xl border border-red-400/30 bg-red-500/10 px-4 py-3 text-red-100">
                <p class="font-semibold">Revisa estos campos:</p>
                <ul class="mt-2 list-disc pl-5 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="grid gap-4 md:grid-cols-4">
            <div class="rounded-3xl bg-white/5 p-5 border border-white/10">
                <p class="text-sm text-slate-300">Productos</p>
                <strong class="mt-2 block text-3xl">{{ $stats['products'] }}</strong>
            </div>
            <div class="rounded-3xl bg-white/5 p-5 border border-white/10">
                <p class="text-sm text-slate-300">Clientes</p>
                <strong class="mt-2 block text-3xl">{{ $stats['customers'] }}</strong>
            </div>
            <div class="rounded-3xl bg-white/5 p-5 border border-white/10">
                <p class="text-sm text-slate-300">Pedidos</p>
                <strong class="mt-2 block text-3xl">{{ $stats['orders'] }}</strong>
            </div>
            <div class="rounded-3xl bg-white/5 p-5 border border-white/10">
                <p class="text-sm text-slate-300">Ventas</p>
                <strong class="mt-2 block text-3xl">${{ number_format($stats['revenue'], 2) }}</strong>
            </div>
        </section>

        <section class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="rounded-3xl bg-white p-6 text-slate-900 shadow-2xl">
                <h2 class="text-2xl font-extrabold">Agregar producto</h2>
                <p class="mt-1 text-slate-500">Completa este formulario para publicar más productos desde el servidor.</p>

                <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-4 md:grid-cols-2">
                    @csrf
                    <label class="block">
                        <span class="text-sm font-medium">Categoría</span>
                        <select name="category_id" class="mt-1 w-full rounded-2xl border-slate-200 focus:border-amber-500 focus:ring-amber-500">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Nombre</span>
                        <input name="name" type="text" value="{{ old('name') }}" placeholder="Ej. Vestido midi" class="mt-1 w-full rounded-2xl border-slate-200 focus:border-amber-500 focus:ring-amber-500">
                    </label>
                    <label class="block md:col-span-2">
                        <span class="text-sm font-medium">Descripción</span>
                        <textarea name="description" rows="3" placeholder="Describe el producto" class="mt-1 w-full rounded-2xl border-slate-200 focus:border-amber-500 focus:ring-amber-500">{{ old('description') }}</textarea>
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Precio</span>
                        <input name="price" type="number" min="0" step="0.01" value="{{ old('price') }}" placeholder="0.00" class="mt-1 w-full rounded-2xl border-slate-200 focus:border-amber-500 focus:ring-amber-500">
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Stock</span>
                        <input name="stock" type="number" min="0" step="1" value="{{ old('stock') }}" placeholder="0" class="mt-1 w-full rounded-2xl border-slate-200 focus:border-amber-500 focus:ring-amber-500">
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Color</span>
                        <input name="color" type="text" value="{{ old('color') }}" placeholder="black, white, blue..." class="mt-1 w-full rounded-2xl border-slate-200 focus:border-amber-500 focus:ring-amber-500">
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Talla</span>
                        <input name="size" type="text" value="{{ old('size') }}" placeholder="S, M, L..." class="mt-1 w-full rounded-2xl border-slate-200 focus:border-amber-500 focus:ring-amber-500">
                    </label>
                    <label class="block md:col-span-2">
                        <span class="text-sm font-medium">Imagen del archivo</span>
                        <input name="image_file" type="file" accept="image/*" class="mt-1 w-full rounded-2xl border-slate-200 bg-white focus:border-amber-500 focus:ring-amber-500">
                        <p class="mt-1 text-xs text-slate-500">Se guardará en <code>public/iloveimages</code>.</p>
                    </label>
                    <label class="block md:col-span-2">
                        <span class="text-sm font-medium">O ruta manual</span>
                        <input name="image_url" type="text" value="{{ old('image_url') }}" placeholder="iloveimages/archivo.jpg" class="mt-1 w-full rounded-2xl border-slate-200 focus:border-amber-500 focus:ring-amber-500">
                    </label>
                    <label class="flex items-center gap-2 md:col-span-2 text-sm">
                        <span class="text-sm font-medium">Estado</span>
                        <select name="is_active" class="mt-1 w-full rounded-2xl border-slate-200 focus:border-amber-500 focus:ring-amber-500">
                            <option value="1" @selected(old('is_active', '1') === '1')>Activo</option>
                            <option value="0" @selected(old('is_active') === '0')>Inactivo</option>
                        </select>
                    </label>
                    <div class="md:col-span-2">
                        <button type="submit" class="rounded-2xl bg-slate-900 px-5 py-3 font-semibold text-white hover:bg-slate-800">Guardar producto</button>
                    </div>
                </form>
            </div>

            <div class="rounded-3xl bg-white/5 p-6 border border-white/10">
                <h2 class="text-2xl font-extrabold">Compras recientes</h2>
                <div class="mt-4 space-y-4">
                    @forelse ($orders as $order)
                        <article class="rounded-2xl bg-black/20 p-4 border border-white/10">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h3 class="font-semibold text-white">{{ $order->customer?->name ?? 'Sin usuario' }}</h3>
                                    <p class="text-sm text-slate-300">{{ $order->customer?->email ?? '' }}</p>
                                </div>
                                <strong class="text-amber-300">${{ number_format($order->total, 2) }}</strong>
                            </div>
                            <p class="mt-2 text-sm text-slate-300">Estado: {{ $order->status }} · {{ $order->items->count() }} productos</p>
                        </article>
                    @empty
                        <p class="text-slate-300">Aún no hay pedidos.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="rounded-3xl bg-white/5 p-6 border border-white/10">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-extrabold">Productos publicados</h2>
                    <p class="text-slate-300">Desde aquí puedes revisar o eliminar productos.</p>
                </div>
            </div>
            <div class="mt-6 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-slate-300">
                        <tr class="border-b border-white/10">
                            <th class="py-3 pr-4">Producto</th>
                            <th class="py-3 pr-4">Categoría</th>
                            <th class="py-3 pr-4">Precio</th>
                            <th class="py-3 pr-4">Stock</th>
                            <th class="py-3 pr-4">Estado</th>
                            <th class="py-3 pr-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr class="border-b border-white/10">
                                <td class="py-3 pr-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ asset($product->image_url) }}" alt="{{ $product->name }}" class="h-14 w-14 rounded-xl object-cover">
                                        <div>
                                            <strong class="block text-white">{{ $product->name }}</strong>
                                            <span class="text-slate-400">{{ $product->color }} · {{ $product->size }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 pr-4 text-slate-300">{{ $product->category?->name }}</td>
                                <td class="py-3 pr-4 text-slate-300">${{ number_format($product->price, 2) }}</td>
                                <td class="py-3 pr-4 text-slate-300">{{ $product->stock }}</td>
                                <td class="py-3 pr-4 text-slate-300">{{ $product->is_active ? 'Activo' : 'Inactivo' }}</td>
                                <td class="py-3 pr-4">
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('¿Eliminar este producto?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-xl border border-red-400/30 px-3 py-2 text-red-200 hover:bg-red-500/10">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
