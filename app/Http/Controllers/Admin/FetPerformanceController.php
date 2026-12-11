<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FetPerformanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class FetPerformanceController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:corporate_tools.view'),
        ];
    }

    public function index(Request $request, FetPerformanceService $service)
    {
        // The 30 day window ends on the requested date (today by default)
        $end = $request->input('date') ? Carbon::parse($request->input('date')) : now();

        $data = $service->getData($end);

        return view('admin.corporate-tools.fet-performance', [
            'start' => $data['start'],
            'end' => $data['end'],
            'cards' => $data['cards'],
            'summaries' => $data['summaries'],
        ]);
    }
}
