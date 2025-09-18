<?php

namespace App\Services;

use App\Http\Requests\ShopInfo\UpdateShopInfoRequest;
use App\Models\ShopInfo;

class ShopInfoService
{
    public function updateShopInfo(UpdateShopInfoRequest $request)
    {
        $shopInfo = ShopInfo::getShopInfo();

        $shopInfo->update($request->validated());

        return $shopInfo;
    }
}
