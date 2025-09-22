<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('admin.products.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'slug'        => 'required|string|max:255|unique:products,slug',
            'price'       => 'required',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:5024',
        ]);

        // jika ada upload gambar baru
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('products', $filename, 'public');
            $validated['image'] = $path;
        }

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return $product;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return $product;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:5024',
        ]);

        // jika ada upload gambar baru
        if ($request->hasFile('image')) {
            $product->image && Storage::disk('public')->delete($product->image);
            $file = $request->file('image');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('products', $filename ,'public');
            $validated['image'] = $path;
        }

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diubah!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->image && Storage::disk('public')->delete($product->image);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }
    public function data()
    {
        $query = Product::with('category');

        return DataTables::eloquent($query)
            ->addColumn('image', function ($row) {
                if ($row->image) {
                    return '<img src="' . asset('storage/' . $row->image) . '" class="w-10 h-10 rounded-lg object-cover">';
                }
                return '<span class="text-gray-400">-</span>';
            })
            ->addColumn('category', function ($row) {
                return $row->category ? $row->category->name : '<span class="text-gray-400">-</span>';
            })
            ->editColumn('price', function ($row) {
                return 'Rp ' . number_format($row->price, 0, ',', '.');
            })
            ->editColumn('status', function ($row) {
                return $row->status === 'active'
                    ? '<span class="px-2 py-1 text-xs rounded bg-green-500 text-white">Aktif</span>'
                    : '<span class="px-2 py-1 text-xs rounded bg-gray-500 text-white">Nonaktif</span>';
            })
            ->addColumn('aksi', function ($row) {
                return '
                <div class="flex items-center gap-2">
                    <button data-id="' . $row->id . '" 
                        class="showBtn p-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 cursor-pointer" 
                        title="Detail">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button data-id="' . $row->id . '" 
                        class="editBtn p-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 cursor-pointer" 
                        title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button data-id="' . $row->id . '" 
                        class="deleteBtn p-2 bg-red-500 text-white rounded-lg hover:bg-red-600 cursor-pointer" 
                        title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            ';
            })
            ->rawColumns(['aksi', 'image', 'status', 'category'])
            ->make(true);
    }
}
