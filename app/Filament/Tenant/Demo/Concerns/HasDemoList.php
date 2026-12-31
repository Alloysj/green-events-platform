<?php

namespace App\Filament\Tenant\Demo\Concerns;

use App\Demo\DemoQuery;

trait HasDemoList
{
    public string $search = '';

    public string $statusFilter = '';

    public int $page = 1;

    public function updatedSearch(): void
    {
        $this->page = 1;
    }

    public function updatedStatusFilter(): void
    {
        $this->page = 1;
    }

    public function gotoPage(int $page): void
    {
        $this->page = max(1, $page);
    }

    protected function paginateRecords(array $records): array
    {
        return DemoQuery::paginate($records, $this->page);
    }
}
