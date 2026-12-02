<?php

declare(strict_types=1);

namespace AdilAzhari\LaravelIdempotency\Support;

final class IdempotencyContext
{
    private ?string $key = null;

    private ?string $scope = null;

    public function set(?string $key, ?string $scope = null): void
    {
        $this->key = $key;
        $this->scope = $scope;
    }

    public function get(): ?string
    {
        return $this->key;
    }

    public static function current(): ?string
    {
        return app(self::class)->get();
    }

    public static function jobKey(string $operation): ?string
    {
        $context = app(self::class);

        if ($context->key === null || $context->scope === null || $context->scope === '' || trim($operation) === '') {
            return null;
        }

        return hash('sha256', serialize([$context->scope, $context->key, $operation]));
    }
}
