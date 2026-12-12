<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use App\Support\SiteData;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $query = mb_substr(trim($request->string('q')->toString()), 0, 100);
        $locale = app()->getLocale();

        $builder = Product::active()
            ->with(['brand', 'variant.collection', 'grammage'])
            ->whereHas('brand', static fn ($q) => $q->where('is_active', true));

        if ($query !== '') {
            $escaped = addcslashes(mb_strtolower($query, 'UTF-8'), '%_\\');
            $lowerPattern = '%'.$escaped.'%';

            $builder->where(function (Builder $sub) use ($lowerPattern): void {
                $this->whereJsonLikeInsensitive($sub, 'products.name', 'id', $lowerPattern, 'and');
                $this->whereJsonLikeInsensitive($sub, 'products.name', 'en', $lowerPattern, 'or');
                $this->whereJsonLikeInsensitive($sub, 'products.pack_label', 'id', $lowerPattern, 'or');
                $this->whereJsonLikeInsensitive($sub, 'products.pack_label', 'en', $lowerPattern, 'or');

                $sub->orWhereHas('brand', static function (Builder $b) use ($lowerPattern): void {
                    $b->whereRaw('LOWER(brands.name) LIKE ?', [$lowerPattern]);
                });

                $sub->orWhereHas('variant', function (Builder $v) use ($lowerPattern): void {
                    $this->whereJsonLikeInsensitive($v, 'product_variants.name', 'id', $lowerPattern, 'and');
                    $this->whereJsonLikeInsensitive($v, 'product_variants.name', 'en', $lowerPattern, 'or');
                });
            });
        }

        $products = $builder->limit(15)->get();

        $results = $products->map(static function (Product $product) use ($locale): array {
            $brand = $product->brand;
            $supressoAnchor = '';
            if ($product->variant !== null) {
                $collectionSlug = $product->variant->collection?->slug;
                $supressoAnchor = $collectionSlug !== null && $collectionSlug !== ''
                    ? '#variant-'.$collectionSlug.'-'.$product->variant->slug
                    : '#variant-'.$product->variant->slug;
            }

            $url = $brand !== null && $brand->layout_type === Brand::LAYOUT_SUPRESSO
                ? route('products.supresso').$supressoAnchor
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

    /**
     * Perform a case-insensitive LIKE lookup on a JSON translation key across MariaDB, MySQL, and SQLite.
     *
     * @param  Builder<Model>  $query
     */
    private function whereJsonLikeInsensitive(
        Builder $query,
        string $column,
        string $localeKey,
        string $lowerPattern,
        string $boolean = 'and',
    ): void {
        $driver = $query->getConnection()->getDriverName();

        if ($driver === 'mariadb' || $driver === 'mysql') {
            $query->whereRaw(
                "LOWER(JSON_UNQUOTE(JSON_EXTRACT({$column}, '$.\"{$localeKey}\"'))) LIKE ?",
                [$lowerPattern],
                $boolean,
            );

            return;
        }

        if ($driver === 'sqlite') {
            $query->whereRaw(
                "LOWER(json_extract({$column}, '$.{$localeKey}')) LIKE ?",
                [$lowerPattern],
                $boolean,
            );

            return;
        }

        $query->where("{$column}->{$localeKey}", 'like', $lowerPattern, $boolean);
    }
}
