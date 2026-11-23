<?php

namespace App\Livewire\Concerns;

use Carbon\CarbonImmutable;
use Throwable;

trait ParsesDateFilters
{
    /**
     * Parse a Y-m-d filter value from the URL. Anything that is not a real calendar date
     * (for example "2026-13-45", which Carbon would otherwise roll over) is ignored.
     */
    protected function parseDateFilter(string $value): ?CarbonImmutable
    {
        if ($value === '') {
            return null;
        }

        try {
            $date = CarbonImmutable::createFromFormat('!Y-m-d', $value);
        } catch (Throwable) {
            return null;
        }

        return $date !== null && $date->format('Y-m-d') === $value ? $date : null;
    }
}
