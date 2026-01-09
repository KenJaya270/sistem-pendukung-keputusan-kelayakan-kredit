<?php

namespace App\Services;

use App\Models\Rule;

class ForwardChainingEngine
{
    protected array $facts;
    protected array $matchedRules = [];

    public function __construct(array $facts)
    {
        $this->facts = $facts;
    }

    public function run(): array
    {
        $rules = Rule::all();

        foreach ($rules as $rule) {
            if ($this->matchConditions($rule->conditions)) {
                $this->matchedRules[] = $rule->result;
            }
        }

        return $this->finalDecision();
    }

    private function matchConditions(array $conditions): bool
    {
        foreach ($conditions as $field => $condition) {
            foreach ($condition as $operator => $value) {
                if (!$this->compare($this->facts[$field] ?? null, $operator, $value)) {
                    return false;
                }
            }
        }
        return true;
    }

    private function compare($factValue, string $operator, $ruleValue): bool
    {
        if ($factValue === null) return false;

        return match ($operator) {
            '$gte' => $factValue >= $ruleValue,
            '$lte' => $factValue <= $ruleValue,
            '$gt'  => $factValue >  $ruleValue,
            '$lt'  => $factValue <  $ruleValue,
            '$eq'  => $factValue == $ruleValue,
            default => false,
        };
    }

    private function finalDecision(): array
    {
        if (empty($this->matchedRules)) {
            return [
                'kelayakan' => 'TIDAK LAYAK',
                'confidence' => 0
            ];
        }

        $total = 0;
        foreach ($this->matchedRules as $rule) {
            $total += $rule['bobot'];
        }

        return [
            'kelayakan' => 'LAYAK',
            'confidence' => round($total / count($this->matchedRules), 2)
        ];
    }
}
