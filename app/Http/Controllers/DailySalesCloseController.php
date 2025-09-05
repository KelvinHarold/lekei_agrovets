<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DailySalesClose;
use App\Models\DailySalesCloseDetail;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DailySalesRangeExport;

class DailySalesCloseController extends Controller
{
   public function index(Request $request)
    {
        $query = DailySalesClose::with('details')->orderBy('created_at', 'desc');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start = Carbon::parse($request->start_date)->startOfDay();
            $end   = Carbon::parse($request->end_date)->endOfDay();
            $query->whereBetween('date', [$start, $end]);
        }

        // ✅ use paginate instead of get
        $closures = $query->paginate(5);

        return view('daily_sales_closes.index', compact('closures'));
    }

    public function export(Request $request)
    {
        $query = DailySalesCloseDetail::query()->with('dailyClose');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start = Carbon::parse($request->start_date)->startOfDay();
            $end   = Carbon::parse($request->end_date)->endOfDay();

            $query->whereHas('dailyClose', function ($q) use ($start, $end) {
                $q->whereBetween('date', [$start, $end]);
            });
        }

        $details = $query->get();

        return Excel::download(
            new DailySalesRangeExport($details, $request->start_date, $request->end_date),
            'sales_report.xlsx'
        );
    }
}
