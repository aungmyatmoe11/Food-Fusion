<?php

namespace App\Http\Controllers;

use App\Http\Repositories\OrderRepository;
use App\Http\Requests\Order\CreateOrderRequest;
use App\Http\Resources\Order\OrderDetailResource;
use App\Http\Resources\Order\OrderListResource;
use App\Http\Resources\Product\ProductListResource;
use App\Http\Resources\ShopInfo\ShopInfoResource;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShopInfo;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        protected readonly OrderRepository $orderRepo,
    ) {}

    public function index(Request $request)
    {
        $orders = $this->orderRepo->getOrders($request);

        return inertia('Orders/Index', [
            'orders' => OrderListResource::collection($orders),
        ]);
    }

    public function create()
    {
        $products = Product::where('status', 'active')
            ->with(['category:id,name', 'uploads'])
            ->get();

        $categories = Category::where('status', 'active')
            ->select('id', 'name')
            ->get();

        return inertia('Orders/POSCreate', [
            'products' => ProductListResource::collection($products),
            'categories' => $categories,
        ]);
    }

    public function store(CreateOrderRequest $request)
    {
        $order = $this->orderRepo->createOrder($request);

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Order created successfully!');
    }

    public function show(Order $order)
    {
        $order->load('orderItems.product');
        $shopInfo = ShopInfo::getShopInfo();

        return inertia('Orders/Show', [
            'order' => new OrderDetailResource($order),
            'shopInfo' => new ShopInfoResource($shopInfo),
        ]);
    }

    public function printVoucher(Order $order)
    {
        $order->load('orderItems.product');
        $shopInfo = ShopInfo::getShopInfo();

        return inertia('Orders/PrintVoucher', [
            'order' => new OrderDetailResource($order),
            'shopInfo' => new ShopInfoResource($shopInfo),
        ]);
    }

    public function printLabel(Order $order)
    {
        $order->load('orderItems.product');
        $shopInfo = ShopInfo::getShopInfo();

        return inertia('Orders/PrintLabel', [
            'order' => new OrderDetailResource($order),
            'shopInfo' => new ShopInfoResource($shopInfo),
        ]);
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order deleted successfully!');
    }
}
