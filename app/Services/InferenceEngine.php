<?php

namespace App\Services;

class InferenceEngine
{
    protected array $facts;
    protected array $rules;
    protected array $finalResults = [];
    protected bool $newFactAdded = true;
    protected array $intermediateReasons = [];
    protected array $appliedRules = [];

    public function __construct(array $facts, array $rules)
    {
        $this->facts = $facts;
        $this->rules = $rules;

        // fakta turunan awal
        $this->facts['debit_credit_ratio'] =
            $facts['total_debit'] > 0
                ? $facts['total_debit'] / max($facts['total_credit'], 1)
                : 0;

        $this->facts['avg_income'] =
            $facts['total_credit'] / max($facts['active_months'], 1);
    }

    public function run(): array
    {
        /** 1️⃣ FORWARD CHAINING (INTERMEDIATE) */
        while ($this->newFactAdded) {
            $this->newFactAdded = false;

            foreach ($this->rules as $rule) {
                if ($rule['type'] !== 'intermediate') continue;

                if ($this->ruleMatches($rule['conditions'])) {
                    $this->applyConclusion($rule['conclusion']);

                    if (!in_array($rule['kode'], $this->appliedRules)) {
                        $this->appliedRules[] = $rule['kode'];
                        if (isset($rule['reason'])) {
                            $this->intermediateReasons[] = $rule['reason'];
                        }
                    }
                }
            }
        }

        /** 2️⃣ FINAL RULE EVALUATION */
        foreach ($this->rules as $rule) {
            if ($rule['type'] !== 'final') continue;

            if ($this->ruleMatches($rule['conditions'])) {
                $this->finalResults[] = [
                    'kelayakan' => $rule['conclusion']['kelayakan'],
                    'cf'        => $rule['cf'],
                    'reason'    => $rule['reason'] ?? []
                ];
            }
        }

        return $this->resolveFinalDecision();
    }

    protected function ruleMatches(array $conditions): bool
    {
        foreach ($conditions as $fact => $condition) {
            if (!array_key_exists($fact, $this->facts)) return false;

            if (is_array($condition)) {
                foreach ($condition as $op => $val) {
                    if (!$this->compare($this->facts[$fact], $op, $val)) {
                        return false;
                    }
                }
            } else {
                if ($this->facts[$fact] !== $condition) return false;
            }
        }
        return true;
    }

    protected function applyConclusion(array $conclusion): void
    {
        foreach ($conclusion as $fact => $value) {
            if (!array_key_exists($fact, $this->facts)) {
                $this->facts[$fact] = $value;
                $this->newFactAdded = true;
            }
        }
    }

    protected function compare($a, string $op, $b): bool
    {
        return match ($op) {
            '$gt' => $a > $b,
            '$gte' => $a >= $b,
            '$lt' => $a < $b,
            '$lte' => $a <= $b,
            '$eq' => $a == $b,
            '$ne' => $a != $b,
            default => false
        };
    }

    protected function resolveFinalDecision(): array
    {
        if (empty($this->finalResults)) {
            return [
                'kelayakan' => 'TIDAK_LAYAK',
                'confidence' => 0,
                'analysis' => array_merge(
                    $this->intermediateReasons,
                    ['Tidak ada aturan kelayakan yang terpenuhi']
                ),
                'facts' => $this->facts
            ];
        }

        usort($this->finalResults, fn($a, $b) => $b['cf'] <=> $a['cf']);
        $best = $this->finalResults[0];

        $finalReasons = is_array($best['reason']) ? $best['reason'] : [$best['reason']];

        return [
            'kelayakan' => $best['kelayakan'],
            'confidence' => $best['cf'],
            'analysis' => array_merge($this->intermediateReasons, $finalReasons),
            'facts' => $this->facts
        ];
    }
}
