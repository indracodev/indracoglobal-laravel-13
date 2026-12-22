<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\NewsArticle;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $xml = Cache::remember('indraco.sitemap.xml', 3600, function (): string {
            $staticRoutes = [
                ['name' => 'home', 'priority' => '1.0', 'changefreq' => 'weekly'],
                ['name' => 'about', 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['name' => 'products.index', 'priority' => '0.9', 'changefreq' => 'weekly'],
                ['name' => 'foodservice', 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['name' => 'equipment', 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['name' => 'businesses', 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['name' => 'store', 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['name' => 'news', 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['name' => 'downloads', 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['name' => 'career', 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['name' => 'contact', 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['name' => 'links', 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['name' => 'privacy', 'priority' => '0.3', 'changefreq' => 'yearly'],
                ['name' => 'terms', 'priority' => '0.3', 'changefreq' => 'yearly'],
            ];

            $entries = [];

            foreach ($staticRoutes as $item) {
                $idUrl = route($item['name'], ['locale' => 'id']);
                $enUrl = route($item['name'], ['locale' => 'en']);

                $entries[] = $this->makeEntry($idUrl, $idUrl, $enUrl, null, $item['changefreq'], $item['priority']);
                $entries[] = $this->makeEntry($enUrl, $idUrl, $enUrl, null, $item['changefreq'], $item['priority']);
            }

            $supressoBrand = Brand::active()
                ->where('layout_type', Brand::LAYOUT_SUPRESSO)
                ->first(['updated_at']);

            if ($supressoBrand !== null) {
                $idUrl = route('products.supresso', ['locale' => 'id']);
                $enUrl = route('products.supresso', ['locale' => 'en']);
                $lastmod = $supressoBrand->updated_at?->toAtomString();

                $entries[] = $this->makeEntry($idUrl, $idUrl, $enUrl, $lastmod, 'weekly', '0.9');
                $entries[] = $this->makeEntry($enUrl, $idUrl, $enUrl, $lastmod, 'weekly', '0.9');
            }

            $nonSupressoBrands = Brand::active()
                ->where('layout_type', '!=', Brand::LAYOUT_SUPRESSO)
                ->get(['slug', 'updated_at']);

            foreach ($nonSupressoBrands as $brand) {
                $idUrl = route('products.non-supresso', ['locale' => 'id', 'brand' => $brand->slug]);
                $enUrl = route('products.non-supresso', ['locale' => 'en', 'brand' => $brand->slug]);
                $lastmod = $brand->updated_at?->toAtomString();

                $entries[] = $this->makeEntry($idUrl, $idUrl, $enUrl, $lastmod, 'weekly', '0.8');
                $entries[] = $this->makeEntry($enUrl, $idUrl, $enUrl, $lastmod, 'weekly', '0.8');
            }

            $articles = NewsArticle::published()->get(['slug', 'updated_at', 'published_at']);

            foreach ($articles as $article) {
                $idUrl = route('news', ['locale' => 'id', 'slug' => $article->slug]);
                $enUrl = route('news', ['locale' => 'en', 'slug' => $article->slug]);
                $lastmod = ($article->updated_at ?? $article->published_at)?->toAtomString();

                $entries[] = $this->makeEntry($idUrl, $idUrl, $enUrl, $lastmod, 'monthly', '0.7');
                $entries[] = $this->makeEntry($enUrl, $idUrl, $enUrl, $lastmod, 'monthly', '0.7');
            }

            return $this->renderXml($entries);
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * @return array{loc: string, id: string, en: string, lastmod: ?string, changefreq: string, priority: string}
     */
    private function makeEntry(
        string $loc,
        string $idUrl,
        string $enUrl,
        ?string $lastmod,
        string $changefreq,
        string $priority,
    ): array {
        return [
            'loc' => $loc,
            'id' => $idUrl,
            'en' => $enUrl,
            'lastmod' => $lastmod,
            'changefreq' => $changefreq,
            'priority' => $priority,
        ];
    }

    /**
     * @param  list<array{loc: string, id: string, en: string, lastmod: ?string, changefreq: string, priority: string}>  $entries
     */
    private function renderXml(array $entries): string
    {
        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">',
        ];

        foreach ($entries as $entry) {
            $loc = htmlspecialchars($entry['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $id = htmlspecialchars($entry['id'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $en = htmlspecialchars($entry['en'], ENT_XML1 | ENT_QUOTES, 'UTF-8');

            $lines[] = '  <url>';
            $lines[] = "    <loc>{$loc}</loc>";
            $lines[] = "    <xhtml:link rel=\"alternate\" hreflang=\"id\" href=\"{$id}\" />";
            $lines[] = "    <xhtml:link rel=\"alternate\" hreflang=\"en\" href=\"{$en}\" />";
            $lines[] = "    <xhtml:link rel=\"alternate\" hreflang=\"x-default\" href=\"{$id}\" />";

            if ($entry['lastmod'] !== null) {
                $lines[] = "    <lastmod>{$entry['lastmod']}</lastmod>";
            }

            $lines[] = "    <changefreq>{$entry['changefreq']}</changefreq>";
            $lines[] = "    <priority>{$entry['priority']}</priority>";
            $lines[] = '  </url>';
        }

        $lines[] = '</urlset>';

        return implode("\n", $lines)."\n";
    }
}
