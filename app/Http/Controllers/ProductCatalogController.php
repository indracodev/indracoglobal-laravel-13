<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\ProductBanner;
use App\Support\SiteData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductCatalogController extends Controller
{
    public function index(): View
    {
        return view('pages.products', [
            'banners' => ProductBanner::active()->get(),
        ]);
    }

    public function supresso(): View
    {
        $brand = Brand::active()
            ->where('layout_type', Brand::LAYOUT_SUPRESSO)
            ->with([
                'collections' => static fn ($q) => $q->active()->with([
                    'variants' => static fn ($vq) => $vq->active()->with([
                        'products' => static fn ($pq) => $pq->active()->with(['brand', 'variant', 'productType', 'grammage', 'packagingType']),
                    ]),
                ]),
            ])
            ->firstOrFail();

        return view('pages.products-supresso', [
            'brand' => $brand,
        ]);
    }

    public function nonSupresso(Request $request): View
    {
        $brandSlug = $request->query('brand');

        $query = Brand::active()
            ->where('layout_type', Brand::LAYOUT_STANDARD)
            ->with([
                'category',
                'products' => static fn ($pq) => $pq->active()
                    ->where(static function ($vq): void {
                        $vq->whereNull('product_variant_id')
                            ->orWhereHas('variant', static fn ($v) => $v->where('is_active', true));
                    })
                    ->with(['brand', 'variant', 'productType', 'grammage', 'packagingType']),
            ]);

        $brand = is_string($brandSlug) && trim($brandSlug) !== ''
            ? (clone $query)->where('slug', trim($brandSlug))->firstOrFail()
            : $query->firstOrFail();

        return view('pages.products-non-supresso', [
            'brand' => $brand,
        ]);
    }

    public function foodservice(): View
    {
        return view('pages.foodservice', [
            'items' => SiteData::foodserviceItems(),
        ]);
    }

    public function equipment(): View
    {
        return view('pages.equipment', [
            'categories' => SiteData::equipmentCategories(),
        ]);
    }
}
