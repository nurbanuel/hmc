<?php

namespace App\Admin;

use Illuminate\Support\Collection;

final class ResourceRegistry
{
    /** Order defines the sidebar order. */
    private const RESOURCES = [
        Resources\SectionResource::class,
        Resources\ButtonResource::class,
        Resources\MenuResource::class,
        Resources\ServiceResource::class,
        Resources\ProcessStepResource::class,
        Resources\PostResource::class,
        Resources\PageResource::class,
        Resources\RegulationResource::class,
        Resources\MemberResource::class,
        Resources\ProjectResource::class,
        Resources\ServiceRequestResource::class,
        Resources\SubscriptionRequestResource::class,
        Resources\ContactMessageResource::class,
    ];

    /** @var Collection<string, resource>|null */
    private ?Collection $resources = null;

    public function get(string $key): Resource
    {
        return $this->all()->get($key) ?? abort(404);
    }

    /** @return Collection<string, resource> */
    public function all(): Collection
    {
        return $this->resources ??= collect(self::RESOURCES)
            ->map(fn (string $class) => app($class))
            ->keyBy(fn (Resource $resource) => $resource->key());
    }

    /** @return Collection<string, Collection<string, resource>> */
    public function grouped(): Collection
    {
        return $this->all()->groupBy(fn (Resource $resource) => $resource->group(), preserveKeys: true);
    }
}
