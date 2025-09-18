<?php

namespace App\Http\Controllers;

use App\Http\Repositories\ShopInfoRepository;
use App\Http\Requests\ShopInfo\UpdateShopInfoRequest;
use App\Http\Resources\ShopInfo\ShopInfoResource;
use App\Models\ShopInfo;

class ShopInfoController extends Controller
{
    public function __construct(
        protected readonly ShopInfoRepository $shopInfoRepo,
    ) {}

    public function edit()
    {
        $shopInfo = ShopInfo::getShopInfo();

        return inertia('ShopInfo/Edit', [
            'shopInfo' => new ShopInfoResource($shopInfo),
        ]);
    }

    public function update(UpdateShopInfoRequest $request)
    {
        $this->shopInfoRepo->updateShopInfo($request);

        return redirect()->route('admin.shop-info.edit')
            ->with('success', 'Shop information updated successfully!');
    }
}
