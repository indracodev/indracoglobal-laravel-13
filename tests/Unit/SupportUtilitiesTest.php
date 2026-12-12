<?php

namespace Tests\Unit;

use App\Models\ProductVariant;
use App\Support\SiteData;
use Tests\TestCase;

class SupportUtilitiesTest extends TestCase
{
    public function test_safe_color_hex_validates_hex_format_and_falls_back_safely(): void
    {
        $valid = new ProductVariant(['color_hex' => '#a1b2c3']);
        $invalid = new ProductVariant(['color_hex' => 'red; background:url(javascript:alert(1))']);

        $this->assertSame('#a1b2c3', $valid->safeColorHex());
        $this->assertSame('#0c86ad', $invalid->safeColorHex());
    }

    public function test_rating_dots_renders_expected_scale_and_clamps_bounds(): void
    {
        $this->assertSame('● ● ● ◐ ○', SiteData::ratingDots(3.5));
        $this->assertSame('○ ○ ○ ○ ○', SiteData::ratingDots(-2));
        $this->assertSame('● ● ● ● ●', SiteData::ratingDots(10));
    }

    public function test_media_url_normalizes_legacy_template_paths_and_rejects_traversal(): void
    {
        $this->assertNull(SiteData::mediaUrl(null));
        $this->assertNull(SiteData::mediaUrl('../.env'));
        $this->assertSame('https://cdn.example.com/logo.png', SiteData::mediaUrl('https://cdn.example.com/logo.png'));
        $this->assertStringEndsWith('/assets/images/logo-indraco.png', (string) SiteData::mediaUrl('template/assets/images/logo-indraco.png'));
        $this->assertStringEndsWith('/assets/images/logo-indraco.png', (string) SiteData::mediaUrl('assets/images/logo-indraco.png'));
        $this->assertStringEndsWith('/storage/brands/logo.png', (string) SiteData::mediaUrl('brands/logo.png'));
    }
}
