<?php

namespace App\Http\Controllers;

use App\Services\MLService;
use Illuminate\Http\Request;

class MLAnalyticsController extends Controller
{
    private $mlService;

    public function __construct(MLService $mlService)
    {
        $this->mlService = $mlService;
    }

    public function favoriteMenu(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'required|date_format:Y-m-d'
        ]);

        $startTime = microtime(true);
        \Log::info('Calling ML Service...');
        
        $result = $this->mlService->getFavoriteMenu(
            $validated['start_date'],
            $validated['end_date']
        );
        
        $endTime = microtime(true);
        $executionTime = round($endTime - $startTime, 2);
        \Log::info("ML Service responded in {$executionTime} seconds");

        return response()->json($result);
    }

    public function purchasePattern(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'required|date_format:Y-m-d'
        ]);

        $result = $this->mlService->getPurchasePattern(
            $validated['start_date'],
            $validated['end_date']
        );

        return response()->json($result);
    }

    public function salesForecast(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'forecast_days' => 'nullable|integer|min:1|max:365'
        ]);

        $result = $this->mlService->getSalesForecast(
            $validated['product_id'] ??  null,
            $validated['forecast_days'] ?? 30
        );

        return response()->json($result);
    }
}