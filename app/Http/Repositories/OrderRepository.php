<?php

namespace App\Http\Repositories;

use App\Enums\StatusType;
use App\Http\Requests\Order\CreateOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderRepository
{
    public function __construct(
        protected readonly OrderService $orderService,
    ) {}

    public function model(): Order
    {
        return new Order();
    }

    public function getOrders(Request $request)
    {
        $filters = $this->buildFilters($request);

        $query = $this->model()->query()
            ->filter($filters)
            ->with(['orderItems.product'])
            ->LIFO();

        $this->applySorting($request, $query);

        return $query->applyPagination($request);
    }

    private function buildFilters(Request $request): array
    {
        return array_merge(
            ['status' => $request->input('status', StatusType::ACTIVE())],
            $request->only([
                'search_text',
                'status',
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

    public function createOrder(CreateOrderRequest $request)
    {
        return $this->orderService->createOrder($request);
    }
}
