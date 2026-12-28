<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Pending;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\Request;

class StateController extends Controller
{
    public function index(Request $request)
    {
        $shopId = $request->attributes->get('shop_id');

        return response()->json([
            'purchases' => Purchase::where('shop_id', $shopId)->orderBy('id')->get(),
            'sales' => Sale::where('shop_id', $shopId)->orderBy('id')->get(),
            'sale_details' => SaleDetail::where('shop_id', $shopId)->orderBy('id')->get(),
            'expenses' => Expense::where('shop_id', $shopId)->orderBy('id')->get(),
            'pending' => Pending::where('shop_id', $shopId)->orderBy('created_at')->get(),
        ]);
    }
}
