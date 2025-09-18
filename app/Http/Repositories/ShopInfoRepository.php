<?php

namespace App\Http\Repositories;

use App\Http\Requests\ShopInfo\UpdateShopInfoRequest;
use App\Models\ShopInfo;
use App\Services\ShopInfoService;

class ShopInfoRepository
{
    public function __construct(
        protected readonly ShopInfoService $shopInfoService,
    ) {}

    public function model(): ShopInfo
    {
        return new ShopInfo();
    }

    public function updateShopInfo(UpdateShopInfoRequest $request)
    {
        return $this->shopInfoService->updateShopInfo($request);
    }
}
