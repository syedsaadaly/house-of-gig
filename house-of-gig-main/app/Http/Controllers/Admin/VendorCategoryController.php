<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubCategory;
use App\Models\VendorCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VendorCategoryController extends Controller
{
    public function index()
    {
        $categories = VendorCategory::latest()->get();
        return view('admin.vendorCategories.index', compact('categories'));
    }

    public function create()
    {
        $subCategories = SubCategory::orderBy('name')->get();
        return view('admin.vendorCategories.create', compact('subCategories'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name'   => 'required',
                'status' => 'required|boolean',
                'image'  => 'nullable|image',
                'zoom_image'  => 'nullable|image',
                'is_featured' => 'nullable|boolean',
                'sub_categories'  => 'nullable|array',
                'sub_categories.*' => 'nullable|string|max:255',
            ]);

            $category = VendorCategory::create([
                'name'   => $request->name,
                'status' => $request->status,
                'is_feature' => $request->boolean('is_featured'),
            ]);

            if ($request->hasFile('image')) {
                $category
                    ->addMediaFromRequest('image')
                    ->toMediaCollection('category_image');
            }

            if ($request->hasFile('zoom_image')) {
                $category
                    ->addMediaFromRequest('zoom_image')
                    ->toMediaCollection('category_zoom_image');
            }

            if ($request->filled('sub_categories')) {

                $subCategoryIds = [];

                foreach ($request->sub_categories as $name) {
                    if (!empty(trim($name))) {

                        $cleanName = ucwords(strtolower(trim($name)));

                        $subCategory = SubCategory::firstOrCreate(
                            ['name' => $cleanName],
                            ['status' => 1]
                        );

                        $subCategoryIds[] = $subCategory->id;
                    }
                }

                $category->subCategories()->sync($subCategoryIds);
            }

            return redirect()
                ->route('admin.vendorcategories.index')
                ->with('success', 'Vendor Category added successfully');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $category = VendorCategory::with('subCategories')->findOrFail($id);
        $subCategories = SubCategory::orderBy('name')->get();
        $selectedSubCategories = $category->subCategories->pluck('name')->toArray();

        return view('admin.vendorCategories.edit', compact('category', 'subCategories', 'selectedSubCategories' ));
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name'   => 'required|string|max:255',
                'status' => 'required|boolean',
                'image'  => 'nullable|image',
                'zoom_image'  => 'nullable|image',
                'is_featured' => 'nullable|boolean',
                'sub_categories'   => 'nullable|array',
                'sub_categories.*' => 'nullable|string|max:255',
            ]);

            $category = VendorCategory::findOrFail($id);

            $category->update([
                'name'   => $request->name,
                'status' => $request->status,
                'is_feature' => $request->boolean('is_featured'),
            ]);

            if ($request->hasFile('image')) {
                $category->clearMediaCollection('category_image');
                $category
                    ->addMediaFromRequest('image')
                    ->toMediaCollection('category_image');
            }

            if ($request->hasFile('zoom_image')) {
                $category->clearMediaCollection('category_zoom_image');
                $category
                    ->addMediaFromRequest('zoom_image')
                    ->toMediaCollection('category_zoom_image');
            }

            $subCategoryIds = [];

            if ($request->filled('sub_categories')) {

                foreach ($request->sub_categories as $name) {
                    if (!empty(trim($name))) {

                        $cleanName = ucwords(strtolower(trim($name)));

                        $subCategory = SubCategory::firstOrCreate(
                            ['name' => $cleanName],
                            ['status' => 1]
                        );

                        $subCategoryIds[] = $subCategory->id;
                    }
                }
            }

            $category->subCategories()->sync($subCategoryIds);

            return redirect()
                ->route('admin.vendorcategories.index')
                ->with('success', 'Vendor Category updated successfully');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        VendorCategory::findOrFail($id)->delete();
        return back()->with('success', 'Vendor Category deleted');
    }
}
