<?php

namespace App\Enums;

/**
 * The whitelisted comparison operators for IF-THEN rule conditions.
 */
enum RuleOperator: string
{
    case Between = 'between';
    case Equals = 'eq';
    case GreaterThanOrEqual = 'gte';
    case LessThanOrEqual = 'lte';

    /**
     * Get the human readable symbol for the operator.
     */
    public function symbol(): string
    {
        return match ($this) {
            self::Between => __('between'),
            self::Equals => '=',
            self::GreaterThanOrEqual => '≥',
            self::LessThanOrEqual => '≤',
        };
    }

    /**
     * Determine whether the given value satisfies the operator.
     */
    public function evaluate(int $value, ?int $minimum, ?int $maximum): bool
    {
        return match ($this) {
            self::Between => $minimum !== null && $maximum !== null && $value >= $minimum && $value <= $maximum,
            self::Equals => $minimum !== null && $value === $minimum,
            self::GreaterThanOrEqual => $minimum !== null && $value >= $minimum,
            self::LessThanOrEqual => $maximum !== null && $value <= $maximum,
        };
    }
}
