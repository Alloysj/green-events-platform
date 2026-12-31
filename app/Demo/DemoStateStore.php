<?php

namespace App\Demo;

use Illuminate\Support\Str;

class DemoStateStore
{
    public function __construct(private DemoDataset $dataset)
    {
    }

    public function key(): string
    {
        return DemoMode::sessionKey();
    }

    public function initialized(): bool
    {
        return is_array(session($this->key()));
    }

    public function ensureInitialized(): array
    {
        if (! $this->initialized()) {
            $this->reset();
        }

        return $this->all();
    }

    public function all(): array
    {
        $state = session($this->key());

        return is_array($state) ? $state : [];
    }

    public function get(string $collection, ?string $id = null): mixed
    {
        $state = $this->ensureInitialized();

        if ($id === null) {
            return $state[$collection] ?? [];
        }

        return $state[$collection][$id] ?? null;
    }

    public function put(array $state): void
    {
        session([$this->key() => $state]);
    }

    public function update(callable $callback): array
    {
        $state = $this->ensureInitialized();
        $state = $callback($state);
        $this->put($state);

        return $state;
    }

    public function reset(): array
    {
        $state = $this->dataset->make();
        $this->put($state);

        return $state;
    }

    public function forget(): void
    {
        session()->forget($this->key());
    }

    public function nextId(string $prefix): string
    {
        $id = '';

        $this->update(function (array $state) use ($prefix, &$id): array {
            $state['sequences'][$prefix] = (int) ($state['sequences'][$prefix] ?? 0) + 1;
            $id = $prefix.'-new-'.$state['sequences'][$prefix];

            return $state;
        });

        return $id;
    }

    public function find(string $collection, string $id): ?array
    {
        $record = $this->get($collection, $id);

        return is_array($record) ? $record : null;
    }

    public function require(string $collection, string $id): array
    {
        $record = $this->find($collection, $id);

        if (! $record) {
            abort(404);
        }

        return $record;
    }

    public function newActivityId(): string
    {
        return 'act-'.Str::lower(Str::random(10));
    }
}
