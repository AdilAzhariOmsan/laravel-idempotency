<?php

declare(strict_types=1);

namespace AdilAzhari\LaravelIdempotency\Http\Middleware;

use AdilAzhari\LaravelIdempotency\IdempotencyManager;
use Closure;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;

final readonly class IdempotencyMiddleware
{
    public function __construct(
        private IdempotencyManager $manager
    ) {}

    public function handle(
        Request $request,
        Closure $next,
        string $scope = 'optional',
    ): Response {
        $requireScope = match ($scope) {
            'optional' => false,
            'required' => true,
            default => throw new InvalidArgumentException('Idempotency scope mode must be optional or required.'),
        };

        return $this->manager->handle(
            $request,
            $next,
            $requireScope,
        );
    }
}
