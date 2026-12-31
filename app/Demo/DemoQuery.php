<?php

namespace App\Demo;

class DemoQuery
{
    public static function filter(array $records, ?string $search, array $searchFields, ?callable $filter = null): array
    {
        $records = array_values($records);

        if ($filter) {
            $records = array_values(array_filter($records, $filter));
        }

        $search = trim((string) $search);
        if ($search !== '') {
            $needle = mb_strtolower($search);
            $records = array_values(array_filter($records, function (array $record) use ($needle, $searchFields): bool {
                foreach ($searchFields as $field) {
                    $value = mb_strtolower((string) data_get($record, $field, ''));
                    if ($value !== '' && str_contains($value, $needle)) {
                        return true;
                    }
                }

                return false;
            }));
        }

        usort($records, function (array $a, array $b): int {
            return strcmp((string) ($b['updated_at'] ?? $b['created_at'] ?? $b['at'] ?? ''), (string) ($a['updated_at'] ?? $a['created_at'] ?? $a['at'] ?? ''));
        });

        return $records;
    }

    public static function paginate(array $records, int $page, int $perPage = 10): array
    {
        $page = max(1, $page);
        $total = count($records);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);

        return [
            'items' => array_slice($records, ($page - 1) * $perPage, $perPage),
            'page' => $page,
            'pages' => $pages,
            'total' => $total,
            'per_page' => $perPage,
        ];
    }
}
