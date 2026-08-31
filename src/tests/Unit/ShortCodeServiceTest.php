<?php

namespace Tests\Unit;

use App\Services\ShortCodeService;
use Tests\TestCase;


class ShortCodeServiceTest extends TestCase
{
    public function test_generate_returns_string(): void
    {
        $service = new ShortCodeService();
        $code = $service->generate();
        $this->assertIsString($code);
    }

    public function test_generate_returns_code_with_configured_length(): void
    {
        $length = config('shortener.short_code_length');
        $service = new ShortCodeService();
        $code = $service->generate();
        $this->assertSame($length, strlen($code));
    }

    public function test_generate_returns_code_with_allowed_characters(): void
    {
        $service = new ShortCodeService();
        $code = $service->generate();
        $this->assertMatchesRegularExpression(
            '/^[A-Za-z0-9]+$/',
            $code
        );
    }

    public function test_generate_returns_different_codes(): void
    {
        $service = new ShortCodeService();
        $firstCode = $service->generate();
        $secondCode = $service->generate();
        $this->assertNotSame($firstCode, $secondCode);
    }
}
