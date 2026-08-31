<?php

namespace App\Services;

use App\Models\Click;
use App\Models\Link;


class ClickTrackingService
{
    public function track(Link $link, string $ipAddress): Click {
        return $link->clicks()->create([
            'ip_address' => $ipAddress,
        ]);
    }
}
