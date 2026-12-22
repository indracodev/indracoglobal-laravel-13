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

class CatalogStatusController extends Controller
{
    /**
     * Allowlisted catalog resources that support 1-click inline active/inactive toggling.
     *
     * @var array<string, class-string<Model>>
     */
    private const array RESOURCE_MODELS = [
        'brands' => Brand::class,
        'brand-collections' => BrandCollection::class,
        'product-variants' => ProductVariant::class,
        'products' => Product::class,
    ];

    public function update(Request $request, string $resource, int $id): JsonResponse
    {
        $modelClass = self::RESOURCE_MODELS[$resource] ?? null;
        if ($modelClass === null) {
            abort(404);
        }

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $record = $modelClass::query()->findOrFail($id);
        $isActive = (bool) $validated['is_active'];

        $record->forceFill(['is_active' => $isActive])->save();

        SiteData::clearCache();

        return response()->json([
            'message' => $isActive ? 'Item diaktifkan.' : 'Item dinonaktifkan dan disembunyikan dari halaman publik.',
            'is_active' => $isActive,
        ]);
    }
}
