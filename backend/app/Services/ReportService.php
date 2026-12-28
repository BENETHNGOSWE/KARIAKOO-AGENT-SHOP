<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleDetail;

/**
 * Port of the n8n `buildState()` engine — computes the same figures the bot
 * reports, so the portal dashboard and the Telegram bot always agree.
 */
class ReportService
{
    public const SKUS = [
        'MENS_SHOE' => ['label' => "Men's shoes", 'category' => 'Men'],
        'WOMENS_HEEL' => ['label' => "Women's heels", 'category' => 'Women'],
        'WOMENS_SNEAKER' => ['label' => "Women's sneakers", 'category' => 'Women'],
        'WOMENS_FLAT' => ['label' => "Women's flats", 'category' => 'Women'],
    ];

    public function forShop(int $shopId): array
    {
        $purchases = Purchase::where('shop_id', $shopId)->orderBy('date')->orderBy('id')->get();
        $sales = Sale::where('shop_id', $shopId)->orderBy('date')->orderBy('id')->get();
        $details = SaleDetail::where('shop_id', $shopId)->get();
        $expenses = Expense::where('shop_id', $shopId)->get();

        $today = now()->format('Y-m-d');
        $month = now()->format('Y-m');

        $stock = $this->stock($purchases, $details);

        return [
            'generated_at' => now()->toIso8601String(),
            'totals' => $this->totals($sales, $details, $expenses, $stock, $today, $month),
            'stock' => $stock,
            'inventory' => $this->inventory($purchases, $details),
            'low_stock' => collect($stock)->filter(fn ($s) => $s['received'] > 0 && $s['remaining'] <= 2)->values()->all(),
            'shipments' => $this->shipments($purchases, $details),
            'pnl_monthly' => $this->pnlMonthly($sales, $details, $expenses),
        ];
    }

    private function stock($purchases, $details): array
    {
        $stock = [];
        foreach (self::SKUS as $sku => $meta) {
            $stock[$sku] = [
                'sku' => $sku,
                'label' => $meta['label'],
                'category' => $meta['category'],
                'received' => 0,
                'sold' => 0,
                'remaining' => 0,
                'value' => 0,
            ];
        }

        foreach ($purchases as $p) {
            if (isset($stock[$p->sku])) {
                $stock[$p->sku]['received'] += $p->qty;
            }
        }
        foreach ($details as $d) {
            if (isset($stock[$d->sku])) {
                $stock[$d->sku]['sold'] += $d->qty;
            }
        }

        foreach ($stock as $sku => &$s) {
            $s['remaining'] = $s['received'] - $s['sold'];
        }
        unset($s);

        // inventory value = remaining per (batch, sku) * landed cost
        foreach ($purchases->groupBy('batch_id') as $items) {
            foreach ($items->groupBy('sku') as $sku => $skuItems) {
                $received = $skuItems->sum('qty');
                $sold = $details->where('batch_id', $items->first()->batch_id)->where('sku', $sku)->sum('qty');
                $remaining = max(0, $received - $sold);
                $stock[$sku]['value'] += $remaining * $skuItems->first()->landed_unit_cost;
            }
        }

        return array_values($stock);
    }

    private function totals($sales, $details, $expenses, $stock, string $today, string $month): array
    {
        $todaySales = $sales->filter(fn ($s) => $this->ymd($s->date) === $today);
        $monthSales = $sales->filter(fn ($s) => $this->ymd($s->date, 'Y-m') === $month);

        $todayIds = $todaySales->pluck('sale_id');
        $monthIds = $monthSales->pluck('sale_id');

        $todayRevenue = $todaySales->sum('total_amount');
        $todayCogs = $details->whereIn('sale_id', $todayIds)->sum('cost_total');
        $todayOpex = $expenses->filter(fn ($e) => strtolower((string) $e->capitalised) !== 'yes' && $this->ymd($e->date) === $today)->sum('amount');

        $monthRevenue = $monthSales->sum('total_amount');
        $monthCogs = $details->whereIn('sale_id', $monthIds)->sum('cost_total');
        $monthOpex = $expenses->filter(fn ($e) => strtolower((string) $e->capitalised) !== 'yes' && $this->ymd($e->date, 'Y-m') === $month)->sum('amount');

        $allRevenue = $sales->sum('total_amount');
        $allCogs = $details->sum('cost_total');
        $allOpex = $expenses->filter(fn ($e) => strtolower((string) $e->capitalised) !== 'yes')->sum('amount');

        return [
            'today' => [
                'date' => $today,
                'revenue' => $todayRevenue,
                'cogs' => $todayCogs,
                'gross_profit' => $todayRevenue - $todayCogs,
                'opex' => $todayOpex,
                'net_profit' => $todayRevenue - $todayCogs - $todayOpex,
                'sales_count' => $todaySales->count(),
                'pairs' => $details->whereIn('sale_id', $todayIds)->sum('qty'),
            ],
            'month' => [
                'month' => $month,
                'revenue' => $monthRevenue,
                'cogs' => $monthCogs,
                'gross_profit' => $monthRevenue - $monthCogs,
                'opex' => $monthOpex,
                'net_profit' => $monthRevenue - $monthCogs - $monthOpex,
                'sales_count' => $monthSales->count(),
                'pairs' => $details->whereIn('sale_id', $monthIds)->sum('qty'),
            ],
            'all_time' => [
                'revenue' => $allRevenue,
                'cogs' => $allCogs,
                'gross_profit' => $allRevenue - $allCogs,
                'opex' => $allOpex,
                'net_profit' => $allRevenue - $allCogs - $allOpex,
            ],
            'pairs' => [
                'received' => collect($stock)->sum('received'),
                'sold' => collect($stock)->sum('sold'),
                'remaining' => collect($stock)->sum('remaining'),
            ],
            'inventory_value' => collect($stock)->sum('value'),
        ];
    }

    private function inventory($purchases, $details): array
    {
        $rows = [];
        foreach ($purchases->groupBy('batch_id') as $batchId => $items) {
            foreach ($items->groupBy('sku') as $sku => $skuItems) {
                $first = $skuItems->first();
                $received = $skuItems->sum('qty');
                $sold = $details->where('batch_id', $batchId)->where('sku', $sku)->sum('qty');
                $remaining = max(0, $received - $sold);

                $rows[] = [
                    'batch_id' => $batchId,
                    'batch_name' => $first->batch_name,
                    'sku' => $sku,
                    'label' => self::SKUS[$sku]['label'] ?? $sku,
                    'received' => $received,
                    'sold' => $sold,
                    'remaining' => $remaining,
                    'landed_unit_cost' => $first->landed_unit_cost,
                    'value' => $remaining * $first->landed_unit_cost,
                ];
            }
        }
        return $rows;
    }

    private function shipments($purchases, $details): array
    {
        $out = [];
        foreach ($purchases->groupBy('batch_id') as $batchId => $items) {
            $first = $items->first();
            $pairsIn = $items->sum('qty');
            $investment = $items->sum('total_landed_cost');
            $batchDetails = $details->where('batch_id', $batchId);
            $pairsSold = $batchDetails->sum('qty');
            $revenue = $batchDetails->sum('revenue');
            $cogs = $batchDetails->sum('cost_total');

            $unsold = 0;
            foreach ($items as $p) {
                $soldThis = $details->where('batch_id', $batchId)->where('sku', $p->sku)->sum('qty');
                $unsold += max(0, $p->qty - $soldThis) * $p->landed_unit_cost;
            }

            $out[] = [
                'batch_id' => $batchId,
                'name' => $first->batch_name,
                'date' => $this->ymd($first->date),
                'pairs_in' => $pairsIn,
                'investment' => $investment,
                'pairs_sold' => $pairsSold,
                'revenue' => $revenue,
                'cogs' => $cogs,
                'gross_profit' => $revenue - $cogs,
                'remaining_pairs' => $pairsIn - $pairsSold,
                'unsold_value' => $unsold,
                'margin_pct' => $revenue > 0 ? round(($revenue - $cogs) / $revenue * 1000) / 10 : 0,
            ];
        }

        usort($out, fn ($a, $b) => strcmp((string) $a['date'], (string) $b['date']));

        return $out;
    }

    private function pnlMonthly($sales, $details, $expenses): array
    {
        $months = $sales->map(fn ($s) => $this->ymd($s->date, 'Y-m'))->unique()->sort()->values();

        $out = [];
        foreach ($months as $m) {
            $s = $sales->filter(fn ($x) => $this->ymd($x->date, 'Y-m') === $m);
            $ids = $s->pluck('sale_id');
            $revenue = $s->sum('total_amount');
            $cogs = $details->whereIn('sale_id', $ids)->sum('cost_total');
            $opex = $expenses->filter(fn ($e) => strtolower((string) $e->capitalised) !== 'yes' && $this->ymd($e->date, 'Y-m') === $m)->sum('amount');
            $gross = $revenue - $cogs;
            $net = $gross - $opex;

            $out[] = [
                'month' => $m,
                'revenue' => $revenue,
                'cogs' => $cogs,
                'gross_profit' => $gross,
                'opex' => $opex,
                'net_profit' => $net,
                'pairs_sold' => $details->whereIn('sale_id', $ids)->sum('qty'),
                'gross_margin_pct' => $revenue > 0 ? round($gross / $revenue * 1000) / 10 : 0,
                'net_margin_pct' => $revenue > 0 ? round($net / $revenue * 1000) / 10 : 0,
            ];
        }

        return $out;
    }

    private function ymd($carbon, string $format = 'Y-m-d'): ?string
    {
        return $carbon ? $carbon->format($format) : null;
    }
}
