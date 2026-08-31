<?php

namespace Tests\Unit;

use App\Models\Click;
use App\Models\Link;
use App\Services\ClickTrackingService;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tests\TestCase;

class ClickTrackingServiceTest extends TestCase
{
    public function test_track_creates_click_through_link_relationship(): void
    {
        $click = new Click();
        $relation = $this->createMock(HasMany::class);
        $relation
            ->expects(self::once())
            ->method('create')
            ->with(['ip_address' => '127.0.0.1'])
            ->willReturn($click);

        $link = $this->createMock(Link::class);
        $link
            ->expects(self::once())
            ->method('clicks')
            ->willReturn($relation);

        $result = (new ClickTrackingService())->track($link, '127.0.0.1');

        self::assertSame($click, $result);
    }
}
