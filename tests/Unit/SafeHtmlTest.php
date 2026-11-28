<?php

namespace Tests\Unit;

use App\Support\SafeHtml;
use PHPUnit\Framework\TestCase;

class SafeHtmlTest extends TestCase
{
    public function test_it_removes_scripts_event_handlers_and_unsafe_links(): void
    {
        $html = '<p onclick="alert(1)">Hello <script>alert(2)</script><a href="javascript:alert(3)">world</a></p>';

        $safe = SafeHtml::sanitize($html);

        $this->assertStringNotContainsString('onclick', $safe);
        $this->assertStringNotContainsString('<script', $safe);
        $this->assertStringNotContainsString('javascript:', $safe);
        $this->assertStringContainsString('<p>Hello ', $safe);
    }

    public function test_it_keeps_safe_formatting_and_http_links(): void
    {
        $safe = SafeHtml::sanitize('<strong>Design</strong> <a href="https://example.com" target="_blank">details</a>');

        $this->assertStringContainsString('<strong>Design</strong>', $safe);
        $this->assertStringContainsString('href="https://example.com"', $safe);
        $this->assertStringNotContainsString('target=', $safe);
    }
}
