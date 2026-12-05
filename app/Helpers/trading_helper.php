<?php

/**
 * Ichalkaranji trading formula helpers (Excel parity + unit tests).
 */

if (!function_exists('tradingPendingMeters')) {
    /** Pending = Total − Dispatched (Excel Summary). */
    function tradingPendingMeters(float $total, float $dispatched): float
    {
        return round($total - $dispatched, 3);
    }
}

if (!function_exists('tradingBalanceMeters')) {
    /**
     * Balance for a roll: full qty if available (status 0/1/2), else 0 when dispatched/ended for sale.
     */
    function tradingBalanceMeters(float $meter, int $rollStatus, int $utilize = 0): float
    {
        if (in_array($rollStatus, [0, 1, 2], true)) {
            return round($meter, 3);
        }
        return 0.0;
    }
}

if (!function_exists('tradingDispatchedMeters')) {
    function tradingDispatchedMeters(float $meter, int $rollStatus, int $utilize = 0): float
    {
        if ($rollStatus === 3 && in_array($utilize, [1, 3, 5, 6], true)) {
            return round($meter, 3);
        }
        return 0.0;
    }
}

if (!function_exists('tradingIsNearZeroPending')) {
    function tradingIsNearZeroPending(float $pending): bool
    {
        return $pending <= 0.01;
    }
}

if (!function_exists('tradingMatrixGrandTotal')) {
    /**
     * @param list<array{cells: array<string,float>, row_total?: float}> $rows
     */
    function tradingMatrixGrandTotal(array $rows): float
    {
        $sum = 0.0;
        foreach ($rows as $row) {
            if (isset($row['row_total'])) {
                $sum += (float) $row['row_total'];
            } elseif (!empty($row['cells']) && is_array($row['cells'])) {
                foreach ($row['cells'] as $v) {
                    $sum += (float) $v;
                }
            }
        }
        return round($sum, 3);
    }
}

if (!function_exists('tradingNormalizeQcStage')) {
    function tradingNormalizeQcStage(int $stage): int
    {
        return in_array($stage, [0, 1, 2], true) ? $stage : 0;
    }
}
