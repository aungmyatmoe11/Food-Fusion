<?php

namespace App\Models;

use App\Enums\CategoryLevel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;

class Category extends BaseModel
{
    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'level',
        'status',
    ];

    // protected $casts = [
    //     'level' => CategoryLevel::class,
    // ];

    protected static function boot()
    {
        parent::boot();
    }

    // RELATIONSHIPS with proper eager loading

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')
            ->orderBy('name'); // Always ordered for consistency
    }

    // Optimized: Get all descendants (children, grandchildren, etc.)
    public function descendants(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')
            ->with('descendants'); // Recursive loading
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // QUERY SCOPES for optimized database queries

    public function scopeRoots(Builder $query): Builder
    {
        return $query->whereNull('parent_id')
            ->where('level', CategoryLevel::LEVEL_1());
    }

    public function scopeByLevel(Builder $query, CategoryLevel|int $level): Builder
    {
        return $query->where('level', $level instanceof CategoryLevel ? $level->value : $level);
    }

    public function scopeWithChildren(Builder $query): Builder
    {
        return $query->with(['children' => function ($q) {
            $q->orderBy('name');
        }]);
    }

    public function scopeWithAllRelations(Builder $query): Builder
    {
        return $query->with(['parent', 'children' => function ($q) {
            $q->orderBy('name');
        }]);
    }

    // OPTIMIZED STATIC METHODS

    public static function getTreeForSelect(?int $maxDepth = null): \Illuminate\Support\Collection
    {
        $categories = static::select('id', 'name', 'slug', 'parent_id', 'level')
            ->orderBy('level')
            ->orderBy('parent_id')
            ->orderBy('name')
            ->get();

        return static::buildTree($categories, null, $maxDepth);
    }

    // Get tree structure efficiently (single query with proper indexes)
    public static function getTree(?int $maxDepth = null, ?string $search = null): \Illuminate\Support\Collection
    {
        // This query uses idx_categories_parent_level index
        $categories = static::select('id', 'name', 'slug', 'parent_id', 'level', 'status', "created_at")
            ->orderBy('level')
            ->orderBy('parent_id')
            ->orderBy('name')
            ->get();

        $tree = static::buildTree($categories, null, $maxDepth);

        if ($search) {
            return static::filterTreeBySearch($tree, $search);
        }

        return $tree;
    }

    // Get level 1 categories with their children efficiently
    public static function getRootsWithChildren(): \Illuminate\Support\Collection
    {
        // Uses idx_categories_level index
        return static::roots()
            ->withChildren()
            ->orderBy('name')
            ->get();
    }

    // Get children by parent ID (optimized for frequent use)
    public static function getChildrenByParent(string $parentId): \Illuminate\Support\Collection
    {
        // Uses idx_categories_parent_id index
        return static::where('parent_id', $parentId)
            ->orderBy('name')
            ->get();
    }

    // HELPER METHODS

    private static function buildTree(
        \Illuminate\Support\Collection $categories,
        ?string $parentId = null,
        ?int $maxDepth = null
    ): \Illuminate\Support\Collection {
        // If we’ve reached the requested depth, don’t attach children
        if ($maxDepth === 0) {
            return collect();
        }


        return $categories
            ->where('parent_id', $parentId)
            ->map(function ($category) use ($categories, $maxDepth) {
                $category->children_collection = static::buildTree(
                    $categories,
                    $category->id,
                    isset($maxDepth) ? $maxDepth - 1 : null
                );
                return $category;
            });
    }

    private static function filterTreeBySearch(Collection $tree, string $search): Collection
    {
        return $tree->filter(function ($node) use ($search) {
            $matched = Str::contains(strtolower($node->name), strtolower($search)) ||
                Str::contains(strtolower($node->slug), strtolower($search));

            // Recursively filter children
            $node->children_collection = static::filterTreeBySearch($node->children_collection ?? collect(), $search);

            // Keep this node if it or any child matches
            return $matched || $node->children_collection->isNotEmpty();
        })->values(); // reset index
    }

    public function getFullPath(): string
    {
        $path = collect([$this->name]);
        $current = $this->parent;

        while ($current) {
            $path->prepend($current->name);
            $current = $current->parent;
        }

        return $path->implode(' > ');
    }

    public function isRoot(): bool
    {
        return $this->level === CategoryLevel::LEVEL_1() && is_null($this->parent_id);
    }

    public function isLeaf(): bool
    {
        return $this->level === CategoryLevel::LEVEL_3();
    }

    public function hasChildren(): bool
    {
        return $this->children()->exists();
    }

    public static function getSelfAndAllDescendantIds(string $categoryId): array
    {
        $ids = [$categoryId]; // ၁။ ရွေးလိုက်တဲ့ Category ID ကို အရင်ဆုံး $ids array ထဲ ထည့်တယ်

        // ၂။ သူ့အောက်က တိုက်ရိုက် ကလေး ID တွေကို ရှာတယ်
        $directChildren = static::where('parent_id', $categoryId)->pluck('id')->all();

        // ၃။ ကလေး ID တစ်ခုချင်းစီအတွက် ဒီ Function ကိုပဲ ပြန်ခေါ်ပြီး သူတို့ရဲ့ ကလေးအဆင့်ဆင့် ID တွေကို ရှာတယ်
        foreach ($directChildren as $childId) {
            $ids = array_merge($ids, static::getSelfAndAllDescendantIds($childId));
        }

        return array_unique($ids); // ၄။ နောက်ဆုံးမှာ ID အားလုံး (Parent + Descendants) ပါတဲ့ Array ကို ပြန်ပေးတယ်
    }
}