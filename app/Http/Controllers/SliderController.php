<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSliderRequest;
use App\Http\Requests\UpdateSliderRequest;
use App\Models\Category;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('admin.sliders.index', compact('categories'));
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
            'title' => 'required',
            'link' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:5024',
            'description' => 'required',
            'status' => 'required'
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('sliders', $filename, 'public');
            $validated['image'] = $path;
        }

        Slider::create($validated);

        return redirect()->route('sliders.index')->with('success', 'Slider berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Slider $slider)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Slider $slider)
    {
        return $slider;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Slider $slider)
    {
        $validated = $request->validate([
            'title' => 'required',
            'link' => 'required',
            'description' => 'required',
            'status' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:5024',
        ]);

        if ($request->hasFile('image')) {
            $slider->image && Storage::disk('public')->delete($slider->image);
            $file = $request->file('image');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('sliders', $filename, 'public');
            $validated['image'] = $path;
        }

        $slider->update($validated);

        return redirect()->route('sliders.index')->with('success', 'Slider berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);
        $slider->image && Storage::disk('public')->delete($slider->image);
        $slider->delete();

        return redirect()->route('sliders.index')->with('success', 'Slider berhasil dihapus!');
    }

    public function data()
    {
        $query = Slider::query();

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
