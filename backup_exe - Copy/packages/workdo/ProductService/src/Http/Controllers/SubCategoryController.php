<?php

namespace Workdo\ProductService\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Workdo\ProductService\Entities\Category;
use Workdo\ProductService\Entities\SubCategory;

class SubCategoryController extends Controller
{
    // GET /category/{category}/subcategory
    public function index($category)
    {
        if (!Auth::user()->isAbleTo('category create')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        $categoryObj = Category::where('id', $category)
            ->where('created_by', creatorId())
            ->where('workspace_id', getActiveWorkSpace())
            ->firstOrFail();

        $subCategories = SubCategory::where('category_id', $category)
            ->where('created_by', creatorId())
            ->where('workspace_id', getActiveWorkSpace())
            ->get();

        return view('product-service::subcategory.index', [
            'category'      => $categoryObj,
            'subCategories' => $subCategories,
        ]);
    }

    // GET /category/{category}/subcategory/create
    public function create($category)
    {
        if (!Auth::user()->isAbleTo('category create')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        $categoryObj = Category::where('id', $category)
            ->where('created_by', creatorId())
            ->where('workspace_id', getActiveWorkSpace())
            ->firstOrFail();

        return view('product-service::subcategory.create', [
            'category' => $categoryObj,
        ]);
    }

    // POST /category/{category}/subcategory
    public function store(Request $request, $category)
    {
        if (!Auth::user()->isAbleTo('category create')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        // ensure parent category exists in this workspace
        Category::where('id', $category)
            ->where('created_by', creatorId())
            ->where('workspace_id', getActiveWorkSpace())
            ->firstOrFail();

        $request->validate([
            'name'  => 'required|max:100',
            'color' => 'nullable|max:50',
        ]);

        $sub = new SubCategory();
        $sub->category_id  = $category;
        $sub->name         = $request->name;
        $sub->color        = $request->color;
        $sub->created_by   = creatorId();
        $sub->workspace_id = getActiveWorkSpace();
        $sub->save();

        return redirect()
            ->route('category.subcategory.index', $category)
            ->with('success', __('Sub Category created successfully.'));
    }

    // GET /category/{category}/subcategory/{subcategory}/edit
    public function edit($category, $subcategory)
    {
        if (!Auth::user()->isAbleTo('category edit')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        $categoryObj = Category::where('id', $category)
            ->where('created_by', creatorId())
            ->where('workspace_id', getActiveWorkSpace())
            ->firstOrFail();

        $subCategoryObj = SubCategory::where('id', $subcategory)
            ->where('category_id', $category)
            ->where('created_by', creatorId())
            ->where('workspace_id', getActiveWorkSpace())
            ->firstOrFail();

        return view('product-service::subcategory.edit', [
            'category'    => $categoryObj,
            'subCategory' => $subCategoryObj,
        ]);
    }

    // PUT /category/{category}/subcategory/{subcategory}
    public function update(Request $request, $category, $subcategory)
    {
        if (!Auth::user()->isAbleTo('category edit')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        $request->validate([
            'name'  => 'required|max:100',
            'color' => 'nullable|max:50',
        ]);

        $sub = SubCategory::where('id', $subcategory)
            ->where('category_id', $category)
            ->where('created_by', creatorId())
            ->where('workspace_id', getActiveWorkSpace())
            ->firstOrFail();

        $sub->name  = $request->name;
        $sub->color = $request->color;
        $sub->save();

        return redirect()
            ->route('category.subcategory.index', $category)
            ->with('success', __('Sub Category updated successfully.'));
    }

    // DELETE /category/{category}/subcategory/{subcategory}
    public function destroy($category, $subcategory)
    {
        if (!Auth::user()->isAbleTo('category delete')) {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

        $sub = SubCategory::where('id', $subcategory)
            ->where('category_id', $category)
            ->where('created_by', creatorId())
            ->where('workspace_id', getActiveWorkSpace())
            ->firstOrFail();

        $sub->delete();

        return redirect()
            ->route('category.subcategory.index', $category)
            ->with('success', __('Sub Category deleted successfully.'));
    }
//   public function listByCategory($categoryId)
// {
//     $subs = SubCategory::where('category_id', $categoryId)
//         ->select('id', 'name')
//         ->orderBy('name')
//         ->get();

//     return response()->json($subs);
// }

}
