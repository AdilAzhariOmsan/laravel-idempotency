<?php

declare(strict_types=1);

namespace AdilAzhari\LaravelIdempotency\Queue\Middleware;

use AdilAzhari\LaravelIdempotency\JobIdempotencyManager;
use Closure;
use Illuminate\Contracts\Queue\Job;

final readonly class JobIdempotencyMiddleware
{
    public function __construct(
        private string $key,
    ) {}

    public function handle(
        object $job,
        Closure $next
    ): void {
        app(JobIdempotencyManager::class)->handle(
            $job,
            $this->key,
            $next,
            static function () use ($job): bool {
                $queuedJob = $job->job ?? null;

                return ! $queuedJob instanceof Job
                    || (! $queuedJob->isReleased() && ! $queuedJob->hasFailed());
            },
        );
    }
}
