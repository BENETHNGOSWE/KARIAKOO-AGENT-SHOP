<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Movement;
use App\Models\Pending;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommitController extends Controller
{
    private const TARGET_MAP = [
        'Sales' => Sale::class,
        'Sales Details' => SaleDetail::class,
        'Stock Movements' => Movement::class,
        'Stock Purchases' => Purchase::class,
        'Expenses' => Expense::class,
    ];

    public function store(Request $request)
    {
        $shopId = $request->attributes->get('shop_id');
        $rows = $request->input('rows', []);
        $pendingId = $request->input('pending_id');

        if (! is_array($rows) || count($rows) === 0) {
            return response()->json(['error' => 'No rows to commit.'], 422);
        }

        $written = 0;

        try {
            DB::transaction(function () use ($rows, $shopId, $pendingId, &$written) {
                foreach ($rows as $row) {
                    if (! is_array($row)) {
                        continue;
                    }

                    $target = $row['_target'] ?? null;
                    unset($row['_target'], $row['shop_id'], $row['id']);

                    $model = self::TARGET_MAP[$target] ?? null;
                    if (! $model) {
                        throw new \InvalidArgumentException("Unknown _target: {$target}");
                    }

                    $row['shop_id'] = $shopId;
                    $model::create($row);
                    $written++;
                }

                if ($pendingId) {
                    Pending::where('shop_id', $shopId)
                        ->where('pending_id', $pendingId)
                        ->update(['status' => 'DONE']);
                }
            });
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        return response()->json(['ok' => true, 'written' => $written]);
    }
}
