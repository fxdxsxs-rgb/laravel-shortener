<?php

namespace Tests\Unit;

use App\Exceptions\ShortCodeGenerationException;
use App\Models\User;
use App\Services\LinkCreationService;
use App\Services\ShortCodeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class LinkCreationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_link_can_be_created(): void
    {
        $user = User::factory()->create();

        $service = new LinkCreationService(
            new ShortCodeService(),
        );

        $link = $service->create(
            userId: $user->id,
            originalUrl: 'https://example.com',
        );

        $this->assertDatabaseHas('links', [
            'id' => $link->id,
            'user_id' => $user->id,
            'original_url' => 'https://example.com',
            'short_code' => $link->short_code,
        ]);
    }

    public function test_collision_with_existing_short_code_is_retried(): void
    {
        $user = User::factory()->create();

        $existingLink = $user->links()->create([
            'original_url' => 'https://example.com/one',
            'short_code' => 'ABC123',
        ]);

        $shortCodeService = Mockery::mock(ShortCodeService::class);

        $shortCodeService
            ->shouldReceive('generate')
            ->twice()
            ->andReturn('ABC123', 'XYZ789');

        $service = new LinkCreationService($shortCodeService);

        $link = $service->create(
            userId: $user->id,
            originalUrl: 'https://example.com/two',
        );

        $this->assertNotSame($existingLink->id, $link->id);
        $this->assertSame('XYZ789', $link->short_code);
    }

    public function test_throws_exception_when_generation_attempts_are_exhausted(): void
    {
        $user = User::factory()->create();

        $user->links()->create([
            'original_url' => 'https://example.com/existing',
            'short_code' => 'ABC123',
        ]);

        $maxAttempts = config('shortener.max_generation_attempts');

        $shortCodeService = Mockery::mock(ShortCodeService::class);

        $shortCodeService
            ->shouldReceive('generate')
            ->times($maxAttempts)
            ->andReturn('ABC123');

        $service = new LinkCreationService($shortCodeService);

        $this->expectException(ShortCodeGenerationException::class);

        $service->create(
            userId: $user->id,
            originalUrl: 'https://example.com/new',
        );
    }
}
