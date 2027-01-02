<?php

declare(strict_types=1);

namespace LaraStrict\Http\Resources;

use Illuminate\Http\Request;
use LaraStrict\Http\Enums\HttpMessage;

class CreatedResource extends MessageResource
{
    public function __construct(
        public readonly int|string|null $id,
    ) {
        parent::__construct(HttpMessage::Created);
    }

    /**
     * @param Request $request
     *
     * @return array<array-key, mixed>
     */
    public function toArray($request)
    {
        return array_merge(parent::toArray($request), [
            'data' => [
                'id' => $this->id,
            ],
        ]);
    }

    public function toResponse($request)
    {
        return parent::toResponse($request)
            ->setStatusCode(201);
    }
}
