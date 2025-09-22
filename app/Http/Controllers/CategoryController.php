<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categoryCount = Category::whereHas('products')->count();
        return view('admin.categories.index', compact('categoryCount'));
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
            'name'  => 'required|string|max:255',
            'slug'  => 'required|string|max:255|unique:categories,slug',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:5024',
        ]);

        // Kalau user upload image
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('categories', $filename, 'public');
            $validated['image'] = $path;
        }

        Category::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return $category;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:5024',
        ]);

        // Kalau user upload image
        if ($request->hasFile('image')) {
            $category->image && Storage::disk('public')->delete($category->image);
            $file = $request->file('image');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('categories', $filename, 'public');
            $validated['image'] = $path;
        }

        $category->update($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->image && Storage::disk('public')->delete($category->image);
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }

    public function data()
    {
        $query = Category::withCount('products');

        return DataTables::eloquent($query)
            ->addColumn('image', function ($row) {
                if ($row->image) {
                    return '<img src="' . asset('storage/' . $row->image) . '" class="w-10 h-10 rounded-lg object-cover">';
                }
                return '<span class="text-gray-400">-</span>';
            })
            ->addColumn('aksi', function ($row) {
                return '
                <div class="flex items-center gap-2">
                    <button data-id="' . $row->id . '" 
                        class="editBtn p-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600" 
                        title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button data-id="' . $row->id . '" 
                        class="deleteBtn p-2 bg-red-500 text-white rounded-lg hover:bg-red-600" 
                        title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            ';
            })
            ->rawColumns(['aksi', 'image'])
            ->make(true);
    }
}
