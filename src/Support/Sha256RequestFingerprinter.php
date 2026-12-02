<?php

declare(strict_types=1);

namespace AdilAzhari\LaravelIdempotency\Support;

use AdilAzhari\LaravelIdempotency\Contracts\RequestFingerprinter;
use Illuminate\Http\Request;
use JsonException;

final readonly class Sha256RequestFingerprinter implements RequestFingerprinter
{
    public function __construct(private bool $includeRawBody = false) {}

    /**
     * @throws JsonException
     */
    public function fingerprint(Request $request): string
    {
        $input = [
            'method' => $request->method(),
            'uri' => $request->path(),
            'query' => $request->query(),
            'body' => $request->all(),
        ];

        if ($this->includeRawBody) {
            $input['raw_body_sha256'] = hash('sha256', $request->getContent());
        }

        return hash('sha256', json_encode($input, JSON_THROW_ON_ERROR));
    }
}
