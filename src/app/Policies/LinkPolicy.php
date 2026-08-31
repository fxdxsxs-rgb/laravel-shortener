<?php

namespace App\Policies;

use App\Models\Link;
use App\Models\User;

class LinkPolicy
{
    private function isOwner(User $user, Link $link): bool
    {
        return $user->id === $link->user_id;
    }

    public function view(User $user, Link $link): bool
    {
        return $this->isOwner($user, $link);
    }

    public function delete(User $user, Link $link): bool
    {
        return $this->isOwner($user, $link);
    }
}
