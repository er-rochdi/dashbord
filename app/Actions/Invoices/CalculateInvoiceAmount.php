<?php

namespace App\Actions\Invoices;

class CalculateInvoiceAmount
{
    /**
     * @param  array<int, array{days: int|string|null, unit_price: int|float|string|null}>  $items
     */
    public function handle(array $items): string
    {
        $total = '0.00';

        foreach ($items as $item) {
            $days = max(0, (int) ($item['days'] ?? 0));
            $unitPrice = $this->normalizeDecimal($item['unit_price'] ?? '0');
            $lineTotal = bcmul((string) $days, $unitPrice, 2);
            $total = bcadd($total, $lineTotal, 2);
        }

        return $total;
    }

    private function normalizeDecimal(int|float|string|null $value): string
    {
        $value = str_replace(',', '.', trim((string) ($value ?? '0')));

        if (! preg_match('/^\d+(\.\d+)?$/', $value)) {
            return '0.00';
        }

        if (! str_contains($value, '.')) {
            return $value.'.00';
        }

        [$whole, $decimal] = explode('.', $value, 2);

        return $whole.'.'.str_pad(substr($decimal, 0, 2), 2, '0');
    }
}
