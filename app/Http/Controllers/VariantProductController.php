<?php

namespace App\Http\Controllers;

use App\Enums\StatusType;
use App\Http\Repositories\VariantProductRepository;
use App\Http\Requests\Product\CreateVariantProductRequest;
use App\Http\Requests\Product\UpdateVariantProductRequest;
use App\Http\Resources\BlankResource;
use App\Http\Resources\Product\ProductDetailResource;
use App\Http\Resources\Product\ProductListResource;
use App\Models\Category;
use App\Models\Product;
use App\Models\VariantType;
use App\Http\Resources\Product\VariantTypeResource;
use App\Services\VariantProductService;
use Illuminate\Http\Request;

class VariantProductController extends Controller
{
    public function __construct(
        protected VariantProductService $variantProductService,
        protected VariantProductRepository $variantProductRepo
    ) {}

    // /**
    //  * Display a listing of variant products (Variant products များကို စာရင်းပြခြင်း)
    //  */
    // public function index(Request $request)
    // {
    //     $products = $this->variantProductRepo->getVariantProducts($request);
    //     $categoriesTree = Category::getTree();

    //     return inertia('Products/Index', [
    //         'products' => ProductListResource::collection($products),
    //         'categoriesTree' => BlankResource::collection($categoriesTree),
    //     ]);
    // }

    /**
     * Show the form for creating a new variant product (အသစ် variant product ဖန်တီးရန် form ပြသခြင်း)
     */
    public function create()
    {
        $categoriesTree = Category::getTree();
        $variantTypes = VariantType::active()
            ->with('variantOptions')
            ->ordered()
            ->get();

        return inertia('Products/Create', [
            'categoriesTree' => BlankResource::collection($categoriesTree),
            'variantTypes' => VariantTypeResource::collection($variantTypes),
        ]);
    }

    /**
     * Store a newly created variant product (အသစ် variant product ကို သိမ်းခြင်း)
     */
    public function store(CreateVariantProductRequest $request)
    {
        try {
            $validated = $request->validated();

            // Separate data as expected by service (Service မှ မျှော်လင့်သည့်အတိုင်း ဒေတာများကို ခွဲခြားခြင်း)
            $variants = $validated['variants'] ?? [];

            unset($validated['variants']);

            $this->variantProductService->createVariantProduct($validated, $variants);

            return redirect()->route('admin.products.index');
        } catch (\Exception $e) {
            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified variant product (သီးသန့် variant product ကို ပြသခြင်း)
     */
    public function show(Product $variantProduct)
    {
        $variantProduct = $this->variantProductRepo->getVariantProductWithRelations($variantProduct);
        $stats = $this->variantProductService->getVariantProductStats($variantProduct);

        return inertia('Products/Show', [
            'product' => new ProductDetailResource($variantProduct),
            'stats' => $stats,
        ]);
    }

    /**
     * Show the form for editing the variant product (Variant product ပြင်ဆင်ရန် form ပြသခြင်း)
     */
    public function edit(Product $variantProduct)
    {
        $variantProduct = $this->variantProductRepo->getVariantProductWithRelations($variantProduct);
        $categoriesTree = Category::getTree();
        $variantTypes = VariantType::active()
            ->with('variantOptions')
            ->ordered()
            ->get();

        return inertia('Products/Edit', [
            'product' => new ProductDetailResource($variantProduct),
            'categoriesTree' => BlankResource::collection($categoriesTree),
            'variantTypes' => VariantTypeResource::collection($variantTypes),
        ]);
    }

    /**
     * Update the specified variant product (သီးသန့် variant product ကို အပ်ဒိတ်လုပ်ခြင်း)
     */
    public function update(UpdateVariantProductRequest $request, Product $variantProduct)
    {
        try {
            $validated = $request->validated();

            // Separate data as expected by service (Service မှ မျှော်လင့်သည့်အတိုင်း ဒေတာများကို ခွဲခြားခြင်း)
            $variants = $validated['variants'] ?? [];

            // Remove variants from main product data
            unset($validated['variants']);

            $this->variantProductService->updateVariantProduct($variantProduct, $validated, $variants);

            return redirect()->route('admin.products.index');
        } catch (\Exception $e) {
            return redirect()->back()->withInput();
        }
    }

    /**
     * Toggle active status of variant product (Variant product ၏ active status ကို toggle လုပ်ခြင်း)
     */
    public function toggleActive(Request $request, Product $variantProduct)
    {
        try {
            $validated = $request->validate([
                'is_active' => 'required|boolean',
            ]);

            $variantProduct->update([
                'status' => $validated['is_active'] ? StatusType::ACTIVE() : StatusType::INACTIVE(),
            ]);

            return back();
        } catch (\Exception $e) {
            return back()->withInput();
        }
    }

    // /**
    //  * Remove the specified variant product (သီးသန့် variant product ကို ဖျက်ခြင်း)
    //  */
    // public function destroy(Product $variantProduct)
    // {
    //     try {
    //         // Check if product has variants before deletion (ဖျက်ခြင်းမတိုင်မီ product တွင် variants များရှိမရှိ စစ်ဆေးခြင်း)
    //         if ($variantProduct->variants()->exists()) {
    //             return back()->withErrors(['error' => 'Cannot delete variant product that has variants. Delete variants first.']);
    //         }

    //         // Delete product images first
    //         foreach ($variantProduct->uploads as $upload) {
    //             $this->storageService->deleteFileWithModel($upload);
    //             $upload->delete();
    //         }

    //         $variantProduct->delete();

    //         return redirect()->route('admin.products.index');
    //     } catch (\Exception $e) {
    //         return redirect()->back()->withInput();
    //     }
    // }
}