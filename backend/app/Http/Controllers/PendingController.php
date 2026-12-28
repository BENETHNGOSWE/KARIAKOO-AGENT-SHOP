<?php

namespace App\Http\Controllers;

use App\Models\Pending;
use Illuminate\Http\Request;

class PendingController extends Controller
{
    public function store(Request $request)
    {
        $shopId = $request->attributes->get('shop_id');
        $rows = $request->input('rows', []);

        if (! is_array($rows)) {
            return response()->json(['error' => 'Invalid rows payload.'], 422);
        }

        $written = 0;

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            unset($row['id'], $row['shop_id']);
            $row['shop_id'] = $shopId;

            Pending::create($row);
            $written++;
        }

        return response()->json(['ok' => true, 'written' => $written]);
    }
}
