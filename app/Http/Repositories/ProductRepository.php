<?php

namespace App\Http\Repositories;

use App\Enums\StatusType;
use App\Http\Requests\Product\CreateProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductRepository
{
    public function __construct(
        protected readonly ProductService $productService,
    ) {}

    public function model(): Product
    {
        return new Product();
    }

    /**
     * Get all products (both normal and variant) with pagination and filtering
     */
    public function getAllProducts(Request $request)
    {
        $filters = $this->buildFilters($request);

        $query = Product::query()
            ->with([
                'category:id,name',
                'uploads:id,file_name,file_path,type,file_type,uploadable_id',
                'variants:id,product_id,sku,name,sale_price,original_price,stock,status',
                'variants.variantOptions:id,name,value',
                'variants.variantOptions.variantType:id,name'
            ])
            ->filter($filters)
            ->LIFO();

        $this->applySorting($request, $query);

        return $query->applyPagination($request);
    }

    private function buildFilters(Request $request): array
    {
        return array_merge(
            ['status' => $request->input('status', StatusType::ACTIVE())],
            $request->only([
                'product_type',
                'search_text',
                'category_id',
                'start_date',
                'end_date',
            ])
        );
    }

    private function applySorting(Request $request, $query): void
    {
        if ($sortBy = $request->input('sort_by')) {
            $query->orderBy($sortBy);
        }
    }

    /**
     * Create normal product (without variants)
     */
    public function createProduct(CreateProductRequest $request)
    {
        return $this->productService->createProduct($request);
    }

    /**
     * Update normal product (without variants)
     */
    public function updateProduct(Product $product, UpdateProductRequest $request)
    {
        return $this->productService->updateProduct($request, $product);
    }
}