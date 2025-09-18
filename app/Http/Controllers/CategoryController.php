<?php

namespace App\Http\Controllers;

use App\Enums\CategoryLevel;
use App\Http\Resources\BlankResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Optimized index with minimal queries
    public function index(Request $request)
    {
        // Single query with proper indexes
        $categoriesTree = Category::getTree(null, $request->input('search_text'));

        return inertia('Categories/Index', [
            'categories' => BlankResource::collection($categoriesTree),
        ]);
    }

    public function create()
    {
        $categoriesTree = Category::getTree(2);

        return inertia('Categories/Create', [
            'categoriesTree' => BlankResource::collection($categoriesTree),
        ]);
    }

    // API endpoint for getting children (frequently called)
    public function getChildren(string $parentId)
    {
        // Uses idx_categories_parent_id index - very fast
        $children = Category::getChildrenByParent($parentId);

        return response()->json($children);
    }

    // Get categories by level (optimized)
    public function getByLevel(int $level)
    {
        // Uses idx_categories_level index
        $categories = Category::byLevel($level)
            ->select('id', 'name', 'slug', 'parent_id')
            ->orderBy('name')
            ->get();

        return response()->json($categories);
    }

    // Get level 2 categories by parent (most common query)
    public function getLevel2ByParent(string $parentId)
    {
        // Uses idx_categories_parent_level composite index - extremely fast
        $categories = Category::where('parent_id', $parentId)
            ->where('level', CategoryLevel::LEVEL_2())
            ->select('id', 'name', 'slug')
            ->orderBy('name')
            ->get();

        return response()->json($categories);
    }

    // Tree view with optimized loading
    public function tree()
    {
        // Single optimized query
        $tree = Category::getRootsWithChildren();

        return response()->json($tree);
    }

    // Store with proper validation
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'parent_id' => 'nullable|exists:categories,id',
            'level' => 'required|integer|min:1|max:3',
            'level' => 'required|in:' . implode(',', CategoryLevel::values()),

        ]);


        // Check level consistency
        if ($request->parent_id) {
            $parent = Category::find($request->parent_id);
            if ($parent->level !== ($request->level - 1)) {
                return back()->withErrors(['level' => 'Invalid level for selected parent']);
            }
        }

        Category::create($validated);

        return redirect()->route('admin.categories.index');
    }

    public function show(Category $category)
    {
        return inertia('Categories/Show', [
            'category' => $category,
        ]);
    }

    public function edit(Category $category)
    {
        $categoriesTree = Category::getTree(2);

        $category->load('parent:id,name,level');

        return inertia('Categories/Edit', [
            'category' => $category,
            'categoriesTree' => BlankResource::collection($categoriesTree),
        ]);
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug,' . $category->id,
            'parent_id' => 'nullable|exists:categories,id',
            'level' => 'required|in:' . implode(',', CategoryLevel::values()),

        ]);

        // Check level consistency
        if ($request->parent_id) {
            $parent = Category::find($request->parent_id);
            if ($parent->level !== ($request->level - 1)) {
                return back()->withErrors(['level' => 'Invalid level for selected parent']);
            }
        }

        // Check if category has children
        $hasChildren = Category::where('parent_id', $category->id)->exists();

        // If it has children, block parent_id and level changes
        if ($hasChildren && ($request->parent_id != $category->parent_id || $request->level != $category->level)) {
            return back()->withErrors([
                'parent_id' => 'Cannot change parent or level of a category that has children.',
            ]);
        }


        $category->update($validated);

        return redirect()->route('admin.categories.index');
        //     $products = Product::with([
        //     'category:id,name,slug,parent_id',
        //     'category.parent:id,name,slug,parent_id',
        //     'category.parent.parent:id,name,slug'
        // ])->get();
    }

    public function destroy(Category $category)
    {
        // ! CHECK CATEGORY CHILDREN
        if ($category->children()->exists()) {
            return back()->withErrors(['children' => 'Cannot delete a category that has children.']);
        }

        // ! CHECK CATEGORY PRODUCTS
        if ($category->products()->exists()) {
            return back()->withErrors(['products' => 'Cannot delete a category that has products.']);
        }

        // ! DELETE
        $category->delete();

        return redirect()->route('admin.categories.index');
    }
}