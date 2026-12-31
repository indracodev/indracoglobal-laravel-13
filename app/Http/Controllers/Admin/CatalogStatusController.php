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
use App\Models\NewsArticle;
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

class CatalogStatusController extends Controller
{
    /**
     * Allowlisted admin resources that support 1-click inline active/published toggling.
     *
     * @var array<string, array{model: class-string<Model>, column: string}>
     */
    public const array RESOURCE_CONFIG = [
        'brands' => ['model' => Brand::class, 'column' => 'is_active'],
        'brand-collections' => ['model' => BrandCollection::class, 'column' => 'is_active'],
        'product-variants' => ['model' => ProductVariant::class, 'column' => 'is_active'],
        'products' => ['model' => Product::class, 'column' => 'is_active'],
        'product-banners' => ['model' => ProductBanner::class, 'column' => 'is_active'],
        'foodservices' => ['model' => FoodserviceItem::class, 'column' => 'is_active'],
        'equipment-categories' => ['model' => EquipmentCategory::class, 'column' => 'is_active'],
        'equipment-items' => ['model' => EquipmentItem::class, 'column' => 'is_active'],
        'product-categories' => ['model' => ProductCategory::class, 'column' => 'is_active'],
        'product-types' => ['model' => ProductType::class, 'column' => 'is_active'],
        'packaging-types' => ['model' => PackagingType::class, 'column' => 'is_active'],
        'grammages' => ['model' => Grammage::class, 'column' => 'is_active'],
        'news' => ['model' => NewsArticle::class, 'column' => 'is_published'],
        'downloads' => ['model' => Download::class, 'column' => 'is_active'],
        'online-stores' => ['model' => OnlineStore::class, 'column' => 'is_active'],
        'social-links' => ['model' => SocialLink::class, 'column' => 'is_active'],
        'links' => ['model' => SiteLink::class, 'column' => 'is_active'],
        'sales-contacts' => ['model' => SalesContact::class, 'column' => 'is_active'],
        'factories' => ['model' => FactoryLocation::class, 'column' => 'is_active'],
        'career-portals' => ['model' => CareerPortal::class, 'column' => 'is_active'],
        'page-sections' => ['model' => PageSection::class, 'column' => 'is_active'],
    ];

    /**
     * @return list<string>
     */
    public static function allowedResources(): array
    {
        return array_keys(self::RESOURCE_CONFIG);
    }

    public function update(Request $request, string $resource, int $id): JsonResponse
    {
        $config = self::RESOURCE_CONFIG[$resource] ?? null;
        if ($config === null) {
            abort(404);
        }

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $modelClass = $config['model'];
        $column = $config['column'];

        $record = $modelClass::query()->findOrFail($id);
        $isActive = (bool) $validated['is_active'];

        $record->forceFill([$column => $isActive])->save();

        SiteData::clearCache();

        $message = $column === 'is_published'
            ? ($isActive ? 'Berita diterbitkan ke halaman publik.' : 'Berita diubah ke draf dan disembunyikan dari publik.')
            : ($isActive ? 'Item diaktifkan.' : 'Item dinonaktifkan dan disembunyikan dari halaman publik.');

        return response()->json([
            'message' => $message,
            'is_active' => $isActive,
        ]);
    }
}
