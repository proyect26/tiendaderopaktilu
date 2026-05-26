<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'categories' => Category::orderBy('name')->get(),
            'products' => Product::with('category')->orderByDesc('id')->get(),
            'orders' => Order::with(['customer', 'items.product'])
                ->orderByDesc('id')
                ->limit(10)
                ->get(),
            'stats' => [
                'products' => Product::count(),
                'customers' => \App\Models\User::where('role', 'customer')->count(),
                'orders' => Order::count(),
                'revenue' => (float) Order::sum('total'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'color' => ['nullable', 'string', 'max:50'],
            'size' => ['nullable', 'string', 'max:10'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'image_url' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'in:1,0'],
        ]);

        $data['is_active'] = (int) $data['is_active'];

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $directory = public_path('iloveimages');
            if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
                return back()->withErrors(['image_file' => 'No se pudo crear la carpeta de imágenes.'])->withInput();
            }

            $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            $filename = sprintf(
                '%s-%s.%s',
                $baseName ?: 'producto',
                now()->format('YmdHis'),
                $file->getClientOriginalExtension()
            );

            try {
                $file->move($directory, $filename);
                $data['image_url'] = 'iloveimages/' . $filename;
            } catch (\Throwable $e) {
                Log::error('Error subiendo imagen de producto', [
                    'message' => $e->getMessage(),
                ]);

                return back()
                    ->withErrors(['image_file' => 'No se pudo guardar la imagen. Revisa permisos de la carpeta.'])
                    ->withInput();
            }
        } else {
            $data['image_url'] = $data['image_url'] ?: 'iloveimages/Catalogo-FRESH-2025_page-0001.jpg';
        }

        Product::create($data);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Producto agregado correctamente.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return back()->with('status', 'Producto eliminado correctamente.');
    }
}
