<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    public function run(): void
    {
        $siteLinks = [
            ['icon' => 'website', 'title' => 'Website', 'url' => 'https://www.indracoglobal.com/', 'sort_order' => 1],
            ['icon' => 'indraco-store', 'title' => 'INDRACO Store', 'url' => 'https://www.indracostore.com/', 'sort_order' => 2],
            ['icon' => 'tokopedia', 'title' => 'Tokopedia', 'url' => 'https://www.tokopedia.com/indracoofficial', 'sort_order' => 3],
            ['icon' => 'shopee', 'title' => 'Shopee', 'url' => 'https://shopee.co.id/indracoofficial', 'sort_order' => 4],
            ['icon' => 'lazada', 'title' => 'Lazada', 'url' => 'https://www.lazada.co.id/shop/indraco/', 'sort_order' => 5],
            ['icon' => 'blibli', 'title' => 'Blibli', 'url' => 'https://www.blibli.com/merchant/indraco/INT-60044', 'sort_order' => 6],
            ['icon' => 'tiktok-shop', 'title' => 'TikTok Shop', 'url' => 'https://www.tiktok.com/@indracostore', 'sort_order' => 7],
        ];

        foreach ($siteLinks as $link) {
            SiteLink::query()->updateOrCreate(
                ['icon' => $link['icon'], 'title' => $link['title']],
                array_merge($link, ['open_in_new_tab' => true, 'is_active' => true]),
            );
        }
    }
}
