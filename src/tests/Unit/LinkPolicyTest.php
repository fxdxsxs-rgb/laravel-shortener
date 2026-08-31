<?php

namespace Tests\Unit;

use App\Models\Link;
use App\Models\User;
use App\Policies\LinkPolicy;
use Tests\TestCase;

class LinkPolicyTest extends TestCase
{
    public function test_owner_can_view_link(): void
    {
        $user = new User();
        $user->setAttribute('id', 1);
        $link = new Link(['user_id' => 1]);

        self::assertTrue((new LinkPolicy())->view($user, $link));
    }

    public function test_different_user_cannot_view_link(): void
    {
        $user = new User();
        $user->setAttribute('id', 1);
        $link = new Link(['user_id' => 2]);

        self::assertFalse((new LinkPolicy())->view($user, $link));
    }

    public function test_owner_can_delete_link(): void
    {
        $user = new User();
        $user->setAttribute('id', 1);
        $link = new Link(['user_id' => 1]);

        self::assertTrue((new LinkPolicy())->delete($user, $link));
    }

    public function test_different_user_cannot_delete_link(): void
    {
        $user = new User();
        $user->setAttribute('id', 1);
        $link = new Link(['user_id' => 2]);

        self::assertFalse((new LinkPolicy())->delete($user, $link));
    }
}
