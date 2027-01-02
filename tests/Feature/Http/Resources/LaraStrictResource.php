<?php

declare(strict_types=1);

namespace Tests\LaraStrict\Feature\Http\Resources;

use Illuminate\Http\Request;
use LaraStrict\Http\Resources\JsonResource;

/**
 * @extends JsonResource<TestEntity>
 */
class LaraStrictResource extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array<array-key, mixed>
     */
    public function toArray($request): array
    {
        return [
            'test' => $this->resource->value,
            'instance' => $this->instance(TestAction::class)->execute(),
        ];
    }
}
