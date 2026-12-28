<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Movement;
use App\Models\Pending;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    public function index()
    {
        $shops = Shop::orderBy('id')->get()->map(function ($shop) {
            return [
                'id' => $shop->id,
                'name' => $shop->name,
                'api_token' => $shop->api_token,
                'created_at' => $shop->created_at?->toIso8601String(),
                'revenue' => Sale::where('shop_id', $shop->id)->sum('total_amount'),
                'sales_count' => Sale::where('shop_id', $shop->id)->count(),
                'purchases_count' => Purchase::where('shop_id', $shop->id)->count(),
                'expenses_count' => Expense::where('shop_id', $shop->id)->count(),
            ];
        });

        return response()->json($shops);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:120']);

        $shop = Shop::create([
            'name' => $data['name'],
            'api_token' => Str::uuid()->toString(),
        ]);

        return response()->json([
            'id' => $shop->id,
            'name' => $shop->name,
            'api_token' => $shop->api_token,
            'created_at' => $shop->created_at?->toIso8601String(),
        ], 201);
    }

    public function resetToken(Shop $shop)
    {
        $shop->update(['api_token' => Str::uuid()->toString()]);

        return response()->json([
            'id' => $shop->id,
            'name' => $shop->name,
            'api_token' => $shop->api_token,
        ]);
    }

    public function destroy(Shop $shop)
    {
        DB::transaction(function () use ($shop) {
            Sale::where('shop_id', $shop->id)->delete();
            SaleDetail::where('shop_id', $shop->id)->delete();
            Movement::where('shop_id', $shop->id)->delete();
            Purchase::where('shop_id', $shop->id)->delete();
            Expense::where('shop_id', $shop->id)->delete();
            Pending::where('shop_id', $shop->id)->delete();
            $shop->delete();
        });

        return response()->json(['ok' => true]);
    }
}
