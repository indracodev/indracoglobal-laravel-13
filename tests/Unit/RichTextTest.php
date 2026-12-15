<?php

namespace Tests\Unit;

use App\Support\RichText;
use PHPUnit\Framework\TestCase;

class RichTextTest extends TestCase
{
    public function test_inline_mode_preserves_safe_formatting_and_strips_xss_and_block_wrappers(): void
    {
        $dirty = '<p><span class="fw-thin evil-class" onclick="alert(1)">Jalur</span></p>'
            .'<div><b>Distribusi</b><script>alert("xss")</script></div>';

        $clean = RichText::sanitize($dirty, RichText::MODE_INLINE);

        $this->assertSame('<span class="fw-thin">Jalur</span><br><strong>Distribusi</strong>', $clean);
    }

    public function test_block_mode_sanitizes_links_lists_and_strips_javascript_protocols(): void
    {
        $dirty = '<p>Lihat <a href="https://indracostore.com">Toko</a> dan <a href="javascript:alert(1)">Bahaya</a></p>'
            .'<ul><li style="color:red">Poin <i>Satu</i></li></ul>'
            .'<iframe src="https://evil.example"></iframe>';

        $clean = RichText::sanitize($dirty, RichText::MODE_BLOCK);

        $this->assertSame(
            '<p>Lihat <a href="https://indracostore.com" target="_blank" rel="noopener noreferrer">Toko</a> dan Bahaya</p>'
            .'<ul><li>Poin <em>Satu</em></li></ul>',
            $clean,
        );
    }

    public function test_plain_text_renders_paragraphs_and_line_breaks_safely(): void
    {
        $renderedBlock = (string) RichText::block("Paragraf 1 & Kopi\nBaris 2\n\nParagraf 2");
        $renderedInline = (string) RichText::inline("Baris Atas & Bawah\nBaris 2");

        $this->assertSame('<p>Paragraf 1 &amp; Kopi<br>Baris 2</p><p>Paragraf 2</p>', $renderedBlock);
        $this->assertSame('Baris Atas &amp; Bawah<br>Baris 2', $renderedInline);
    }
}
