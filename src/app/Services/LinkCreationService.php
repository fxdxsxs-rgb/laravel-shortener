<?php

namespace App\Services;

use App\Exceptions\ShortCodeGenerationException;
use App\Models\Link;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class LinkCreationService
{
    public function __construct(
        private readonly ShortCodeService $shortCodeService,
    ) {
    }

    public function create(
        int $userId,
        string $originalUrl,
    ): Link {
        $maxAttempts = config('shortener.max_generation_attempts');

        for ($attempt = 0; $attempt < $maxAttempts; $attempt++) {
            $shortCode = $this->shortCodeService->generate();

            try {
                return DB::transaction(
                    function () use ($userId, $originalUrl, $shortCode): Link {
                        return Link::create([
                            'user_id' => $userId,
                            'original_url' => $originalUrl,
                            'short_code' => $shortCode,
                        ]);
                    }
                );
            } catch (UniqueConstraintViolationException) {

            }
        }

        throw new ShortCodeGenerationException(
            'Не удалось сгенерировать уникальную короткую ссылку. Попробуйте позже.'
        );
    }
}
