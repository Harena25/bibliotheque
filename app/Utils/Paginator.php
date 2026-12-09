<?php

declare(strict_types=1);

namespace App\Utils;

/**
 * Pagination arithmetic (LIMIT/OFFSET + data for the `_ui/pager` component).
 */
final class Paginator
{
    /** @var int */
    private $total;

    /** @var int */
    private $perPage;

    /** @var int */
    private $pages;

    /** @var int */
    private $page;

    /**
     * @param int $total   Total number of rows matching the filters
     * @param int $page    Requested page (1-based); clamped to the valid range
     * @param int $perPage Rows per page (>= 1)
     */
    public function __construct(int $total, int $page, int $perPage = 10)
    {
        $this->total = max(0, $total);
        $this->perPage = max(1, $perPage);
        $this->pages = max(1, (int) ceil($this->total / $this->perPage));
        $this->page = min(max(1, $page), $this->pages);
    }

    public function page(): int
    {
        return $this->page;
    }

    public function pages(): int
    {
        return $this->pages;
    }

    public function limit(): int
    {
        return $this->perPage;
    }

    public function offset(): int
    {
        return ($this->page - 1) * $this->perPage;
    }

    /**
     * Data for `$this->ui('pager', ['p' => ...])`.
     *
     * @param string               $noun  Plural noun shown after the total ("adhérents")
     * @param array<string, mixed> $query Other query-string params to keep in the links (q, sort, …)
     * @return array{from: int, to: int, total: int, noun: string, pages: int, current: int, query: array<string, mixed>}
     */
    public function toArray(string $noun, array $query = []): array
    {
        $from = $this->total === 0 ? 0 : $this->offset() + 1;
        $to = min($this->offset() + $this->perPage, $this->total);

        return [
            'from' => $from,
            'to' => $to,
            'total' => $this->total,
            'noun' => $noun,
            'pages' => $this->pages,
            'current' => $this->page,
            'query' => $query,
        ];
    }
}
