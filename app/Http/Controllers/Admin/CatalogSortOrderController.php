<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandCollection;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\SiteData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogSortOrderController extends Controller
{
    /**
     * Allowlisted catalog resources that support inline drag-and-drop and numeric sort reordering.
     *
     * @var array<string, class-string<Model>>
     */
    private const array RESOURCE_MODELS = [
        'brands' => Brand::class,
        'brand-collections' => BrandCollection::class,
        'product-variants' => ProductVariant::class,
        'products' => Product::class,
    ];

    public function update(Request $request, string $resource): JsonResponse
    {
        $modelClass = self::RESOURCE_MODELS[$resource] ?? null;
        if ($modelClass === null) {
            abort(404);
        }

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:500'],
            'items.*.id' => ['required', 'integer', 'min:1'],
            'items.*.sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        /** @var list<array{id: int, sort_order: int}> $items */
        $items = $validated['items'];
        $updatedCount = 0;

        DB::transaction(static function () use ($modelClass, $items, &$updatedCount): void {
            foreach ($items as $entry) {
                $affected = $modelClass::query()
                    ->whereKey((int) $entry['id'])
                    ->update(['sort_order' => (int) $entry['sort_order']]);

                $updatedCount += $affected;
            }
        });

        SiteData::clearCache();

        return response()->json([
            'message' => 'Urutan tampilan berhasil disimpan.',
            'updated' => $updatedCount,
        ]);
    }
}
