<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use App\Support\SiteData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $query = mb_substr(trim($request->string('q')->toString()), 0, 100);
        $locale = app()->getLocale();

        $builder = Product::active()
            ->with(['brand', 'variant', 'grammage'])
            ->whereHas('brand', static fn ($q) => $q->where('is_active', true));

        if ($query !== '') {
            $escaped = addcslashes($query, '%_\\');
            $pattern = '%'.$escaped.'%';

            $builder->where(function ($sub) use ($pattern): void {
                $sub->where('name->id', 'like', $pattern)
                    ->orWhere('name->en', 'like', $pattern)
                    ->orWhere('pack_label->id', 'like', $pattern)
                    ->orWhere('pack_label->en', 'like', $pattern)
                    ->orWhereHas('brand', static fn ($b) => $b->where('name', 'like', $pattern))
                    ->orWhereHas('variant', static fn ($v) => $v->where('name->id', 'like', $pattern)->orWhere('name->en', 'like', $pattern));
            });
        }

        $products = $builder->limit(15)->get();

        $results = $products->map(static function (Product $product) use ($locale): array {
            $brand = $product->brand;
            $url = $brand !== null && $brand->layout_type === Brand::LAYOUT_SUPRESSO
                ? route('products.supresso').($product->variant ? '#variant-'.$product->variant->slug : '')
                : route('products.non-supresso', ['brand' => $brand?->slug ?? '']);

            $pack = $product->translated('pack_label', $locale);
            if ($pack === '' && $product->grammage !== null) {
                $pack = $product->grammage->label;
            }

            return [
                'id' => $product->id,
                'name' => $product->translated('name', $locale),
                'brand' => $brand?->name ?? '',
                'pack' => $pack,
                'image' => SiteData::mediaUrl($product->image),
                'url' => $product->buy_url ?: $url,
                'external' => is_string($product->buy_url) && $product->buy_url !== '',
            ];
        })->values();

        return response()->json([
            'query' => $query,
            'count' => $results->count(),
            'data' => $results,
        ]);
    }
}
