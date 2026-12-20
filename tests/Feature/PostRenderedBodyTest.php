<?php

namespace Tests\Feature;

use App\Models\Post;
use Tests\TestCase;

class PostRenderedBodyTest extends TestCase
{
    public function test_div_br_from_editor_render_as_html_not_literal(): void
    {
        $post = new Post(['body' => '<div>ASKALA44 / ISDICENT 2027<br>https://askala44.sman2mojokerto.sch.id/</div>']);

        $html = $post->renderedBody();

        $this->assertStringNotContainsString('&lt;div&gt;', $html);
        $this->assertStringNotContainsString('&lt;br&gt;', $html);
        $this->assertStringContainsString('<div>ASKALA44 / ISDICENT 2027<br>', $html);
        $this->assertStringContainsString(
            '<a href="https://askala44.sman2mojokerto.sch.id/" rel="noopener">https://askala44.sman2mojokerto.sch.id/</a>',
            $html
        );
    }

    public function test_basic_formatting_and_lists_survive(): void
    {
        $post = new Post(['body' => '<div><strong>Tebal</strong> <em>miring</em><ul><li>Satu</li><li>Dua</li></ul></div>']);

        $html = $post->renderedBody();

        $this->assertStringContainsString('<strong>Tebal</strong>', $html);
        $this->assertStringContainsString('<em>miring</em>', $html);
        $this->assertStringContainsString('<li>Satu</li>', $html);
    }

    public function test_dangerous_html_is_stripped(): void
    {
        $post = new Post(['body' => '<div onclick="alert(1)">Halo<script>alert(2)</script>'
            . '<iframe src="https://jahat.example"></iframe>'
            . '<a href="javascript:alert(3)">klik</a>'
            . '<img src="x" onerror="alert(4)"></div>']);

        $html = $post->renderedBody();

        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('alert(2)', $html);
        $this->assertStringNotContainsString('<iframe', $html);
        $this->assertStringNotContainsString('onclick', $html);
        $this->assertStringNotContainsString('onerror', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringContainsString('Halo', $html);
    }

    public function test_plain_text_still_escaped_with_line_breaks_and_links(): void
    {
        $post = new Post(['body' => "Baris satu <bukan tag\nKunjungi https://pakwi.my.id/ sekarang."]);

        $html = $post->renderedBody();

        $this->assertStringContainsString('&lt;bukan tag', $html);
        $this->assertStringContainsString('<br', $html);
        $this->assertStringContainsString('<a href="https://pakwi.my.id/" rel="noopener">https://pakwi.my.id/</a> sekarang.', $html);
    }

    public function test_existing_link_not_double_wrapped(): void
    {
        $post = new Post(['body' => '<div><a href="https://pakwi.my.id/">https://pakwi.my.id/</a></div>']);

        $html = $post->renderedBody();

        $this->assertSame(1, substr_count($html, '<a '));
    }
}
