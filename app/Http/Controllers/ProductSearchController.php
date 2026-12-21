<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use App\Support\SiteAnalytics;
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
            ->with(['brand', 'variant.collection', 'productType', 'packagingType', 'grammage'])
            ->whereHas('brand', static fn (Builder $q) => $q->where('is_active', true))
            ->where(static function (Builder $q): void {
                $q->whereNull('product_variant_id')
                    ->orWhereHas('variant', static function (Builder $v): void {
                        $v->where('is_active', true)
                            ->where(static function (Builder $vc): void {
                                $vc->whereNull('brand_collection_id')
                                    ->orWhereHas('collection', static fn (Builder $c) => $c->where('is_active', true));
                            });
                    });
            });

        if ($query !== '') {
            $tokens = array_values(array_unique(array_filter(
                preg_split('/\s+/u', mb_strtolower($query, 'UTF-8')) ?: [],
                static fn (string $token): bool => $token !== '',
            )));
            $tokens = array_slice($tokens, 0, 6);
            $escapeClause = $this->likeEscapeClause($builder->getConnection()->getDriverName());

            foreach ($tokens as $token) {
                $escaped = addcslashes($token, '%_\\');
                $lowerPattern = '%'.$escaped.'%';

                $builder->where(function (Builder $sub) use ($lowerPattern, $escapeClause): void {
                    $this->whereJsonLikeInsensitive($sub, 'products.name', 'id', $lowerPattern, 'and');
                    $this->whereJsonLikeInsensitive($sub, 'products.name', 'en', $lowerPattern, 'or');
                    $this->whereJsonLikeInsensitive($sub, 'products.pack_label', 'id', $lowerPattern, 'or');
                    $this->whereJsonLikeInsensitive($sub, 'products.pack_label', 'en', $lowerPattern, 'or');

                    $sub->orWhereHas('brand', static function (Builder $b) use ($lowerPattern, $escapeClause): void {
                        $b->whereRaw("LOWER(brands.name) LIKE ?{$escapeClause}", [$lowerPattern]);
                    });

                    $sub->orWhereHas('variant', function (Builder $v) use ($lowerPattern): void {
                        $v->where('is_active', true);
                        $v->where(function (Builder $vn) use ($lowerPattern): void {
                            $this->whereJsonLikeInsensitive($vn, 'product_variants.name', 'id', $lowerPattern, 'and');
                            $this->whereJsonLikeInsensitive($vn, 'product_variants.name', 'en', $lowerPattern, 'or');
                        });
                    });

                    $sub->orWhereHas('productType', function (Builder $t) use ($lowerPattern): void {
                        $t->where('is_active', true);
                        $t->where(function (Builder $tn) use ($lowerPattern): void {
                            $this->whereJsonLikeInsensitive($tn, 'product_types.name', 'id', $lowerPattern, 'and');
                            $this->whereJsonLikeInsensitive($tn, 'product_types.name', 'en', $lowerPattern, 'or');
                        });
                    });

                    $sub->orWhereHas('packagingType', function (Builder $p) use ($lowerPattern): void {
                        $p->where('is_active', true);
                        $p->where(function (Builder $pn) use ($lowerPattern): void {
                            $this->whereJsonLikeInsensitive($pn, 'packaging_types.name', 'id', $lowerPattern, 'and');
                            $this->whereJsonLikeInsensitive($pn, 'packaging_types.name', 'en', $lowerPattern, 'or');
                        });
                    });

                    $sub->orWhereHas('grammage', static function (Builder $g) use ($lowerPattern, $escapeClause): void {
                        $g->where('is_active', true)
                            ->where(static function (Builder $gl) use ($lowerPattern, $escapeClause): void {
                                $gl->whereRaw("LOWER(grammages.label) LIKE ?{$escapeClause}", [$lowerPattern])
                                    ->orWhereRaw("LOWER(COALESCE(grammages.label_en, '')) LIKE ?{$escapeClause}", [$lowerPattern]);
                            });
                    });
                });
            }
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

            return [
                'id' => $product->id,
                'name' => $product->displayName($locale),
                'brand' => $brand?->name ?? '',
                'pack' => $product->displayPackLabel($locale),
                'image' => SiteData::mediaUrl($product->image),
                'url' => $product->buy_url ?: $url,
                'external' => is_string($product->buy_url) && $product->buy_url !== '',
            ];
        })->values();

        if ($query !== '') {
            SiteAnalytics::recordSearchQuery($request, $query, $locale, $results->count());
        }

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
        $escapeClause = $this->likeEscapeClause($driver);

        if ($driver === 'mariadb' || $driver === 'mysql') {
            $query->whereRaw(
                "LOWER(JSON_UNQUOTE(JSON_EXTRACT({$column}, '$.\"{$localeKey}\"'))) LIKE ?{$escapeClause}",
                [$lowerPattern],
                $boolean,
            );

            return;
        }

        if ($driver === 'sqlite') {
            $query->whereRaw(
                "LOWER(json_extract({$column}, '$.{$localeKey}')) LIKE ?{$escapeClause}",
                [$lowerPattern],
                $boolean,
            );

            return;
        }

        $query->where("{$column}->{$localeKey}", 'like', $lowerPattern, $boolean);
    }

    private function likeEscapeClause(string $driver): string
    {
        if ($driver === 'sqlite') {
            return " ESCAPE '\\'";
        }

        if ($driver === 'mariadb' || $driver === 'mysql') {
            return " ESCAPE '\\\\'";
        }

        return '';
    }
}
