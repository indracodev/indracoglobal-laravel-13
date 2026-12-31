<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandCollection;
use App\Models\CareerPortal;
use App\Models\Download;
use App\Models\EquipmentCategory;
use App\Models\EquipmentItem;
use App\Models\FactoryLocation;
use App\Models\FoodserviceItem;
use App\Models\Grammage;
use App\Models\OnlineStore;
use App\Models\PackagingType;
use App\Models\PageSection;
use App\Models\Product;
use App\Models\ProductBanner;
use App\Models\ProductCategory;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\SalesContact;
use App\Models\SiteLink;
use App\Models\SocialLink;
use App\Support\SiteData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogSortOrderController extends Controller
{
    /**
     * Allowlisted admin resources that support inline drag-and-drop and numeric sort reordering.
     *
     * @var array<string, class-string<Model>>
     */
    public const array RESOURCE_MODELS = [
        'brands' => Brand::class,
        'brand-collections' => BrandCollection::class,
        'product-variants' => ProductVariant::class,
        'products' => Product::class,
        'product-banners' => ProductBanner::class,
        'foodservices' => FoodserviceItem::class,
        'equipment-categories' => EquipmentCategory::class,
        'equipment-items' => EquipmentItem::class,
        'product-categories' => ProductCategory::class,
        'product-types' => ProductType::class,
        'packaging-types' => PackagingType::class,
        'grammages' => Grammage::class,
        'downloads' => Download::class,
        'online-stores' => OnlineStore::class,
        'social-links' => SocialLink::class,
        'links' => SiteLink::class,
        'sales-contacts' => SalesContact::class,
        'factories' => FactoryLocation::class,
        'career-portals' => CareerPortal::class,
        'page-sections' => PageSection::class,
    ];

    /**
     * @return list<string>
     */
    public static function allowedResources(): array
    {
        return array_keys(self::RESOURCE_MODELS);
    }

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
