<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request, ReportService $service)
    {
        $shopId = $request->attributes->get('shop_id');

        return response()->json($service->forShop($shopId));
    }
}
