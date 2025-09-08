<?php

namespace App\Http\Controllers;
use PDF;
use Carbon\Carbon;
use App\Models\Expense;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Mail\SalesClosedSummary;
use App\Models\DailySalesClose; 
use App\Models\StockTransaction;
use Illuminate\Support\Facades\Mail;
use App\Models\DailySalesCloseDetail;


class ReportController extends Controller
{

     // Show the initial Profit & Loss page
    public function profitLoss(Request $request)
    {
        $start = $request->query('start') ? Carbon::parse($request->query('start'))->startOfDay() : Carbon::now()->startOfMonth();
        $end   = $request->query('end') ? Carbon::parse($request->query('end'))->endOfDay() : Carbon::now()->endOfDay();

        $totals = StockTransaction::where('type', StockTransaction::TYPE_OUT)
                    ->whereBetween('created_at', [$start, $end])
                    ->selectRaw('SUM(unit_price * quantity) as total_sales, SUM(discount) as total_discount, SUM((unit_price - unit_cost) * quantity - discount) as total_profit')
                    ->first();

        $totalExpenses = Expense::whereBetween('expense_date', [$start, $end])->sum('amount');

        return view('reports.profit-loss', compact('start', 'end', 'totals', 'totalExpenses'));
    }


public function profitLossPDF(Request $request)
{
    $start = Carbon::parse($request->start)->startOfDay();
    $end   = Carbon::parse($request->end)->endOfDay();

    // Stock In
    $stockIn = StockTransaction::join('products', 'products.id', '=', 'stock_transactions.product_id')
        ->where('type', 'in')
        ->whereBetween('stock_transactions.created_at', [$start, $end])
        ->selectRaw('products.name as product_name, SUM(stock_transactions.quantity) as total_in, SUM(stock_transactions.quantity * stock_transactions.unit_cost) as total_cost')
        ->groupBy('products.name')
        ->get();

    // Stock Out
    $stockOut = StockTransaction::join('products', 'products.id', '=', 'stock_transactions.product_id')
        ->where('type', 'out')
        ->whereBetween('stock_transactions.created_at', [$start, $end])
        ->selectRaw('products.name as product_name, SUM(stock_transactions.quantity) as total_out, SUM(stock_transactions.discount) as total_discount, SUM((stock_transactions.unit_price - stock_transactions.unit_cost) * stock_transactions.quantity - stock_transactions.discount) as profit')
        ->groupBy('products.name')
        ->get();

    // Totals
    $totalDiscount = $stockOut->sum('total_discount');
    $totalProfit = $stockOut->sum('profit');
    $totalExpenses = Expense::whereBetween('expense_date', [$start, $end])->sum('amount');
    $netProfit = $totalProfit - $totalExpenses;
    $status = $netProfit >= 0 ? 'Profit' : 'Loss';

    // Generate PDF
    $pdf = Pdf::loadView('reports.profit-loss-pdf', [
        'start' => $start,
        'end' => $end,
        'stockIn' => $stockIn,
        'stockOut' => $stockOut,
        'totalExpenses' => $totalExpenses,
        'totalDiscount' => $totalDiscount,
        'totalProfit' => $totalProfit,
        'netProfit' => $netProfit,
        'status' => $status,
    ]);

    return $pdf->download('profit_loss_report_' . $start->format('Ymd') . '_' . $end->format('Ymd') . '.pdf');
}



    // Calculate Net Profit / Loss
    public function calculateProfitLoss(Request $request)
    {
        $start = Carbon::parse($request->start)->startOfDay();
        $end   = Carbon::parse($request->end)->endOfDay();

        $totals = StockTransaction::where('type', StockTransaction::TYPE_OUT)
                    ->whereBetween('created_at', [$start, $end])
                    ->selectRaw('SUM(unit_price * quantity) as total_sales, SUM(discount) as total_discount, SUM((unit_price - unit_cost) * quantity - discount) as total_profit')
                    ->first();

        $totalExpenses = Expense::whereBetween('expense_date', [$start, $end])->sum('amount');

        $netProfit = $totals->total_profit - $totalExpenses;
        $status = $netProfit >= 0 ? 'Profit' : 'Loss';

        return view('reports.profit-loss', compact('start', 'end', 'totals', 'totalExpenses', 'netProfit', 'status'));
    }


    
    // ----------------- STOCK REPORT -----------------
public function stockReport()
{
    // Fetch all products that have at least one OUT transaction that is still open
    $products = Product::whereHas('transactions', function ($q) {
        $q->where('type', StockTransaction::TYPE_OUT)
          ->where('is_closed', false); // only open transactions
    })->get();

    // Total stock value (for displayed products)
    $total_stock_value = $products->sum(function ($p) {
        return $p->quantity * $p->cost_price;
    });

    // Prepare per-product sold quantity, discount, and profit
    $products = $products->map(function ($p) {
        $soldTransactions = $p->transactions()
            ->where('type', StockTransaction::TYPE_OUT)
            ->get();

        $totalSoldQty = $soldTransactions->sum('quantity');

        $profit = $soldTransactions->sum(function ($t) {
            $gross = ($t->unit_price - $t->unit_cost) * $t->quantity;
            return $gross - $t->discount;
        });

        return [
            'name'          => $p->name,
            'quantity'      => $p->quantity,
            'cost_price'    => $p->cost_price,
            'selling_price' => $p->selling_price,
            'total_sold'    => $totalSoldQty,
            'profit'        => $profit,
            'discount'      => $soldTransactions->sum('discount'),

            'is_closed'     => $soldTransactions->every(fn($t) => $t->is_closed),
            'closed_at'     => optional($soldTransactions->max('closed_at')),
        ];
    });

    $total_profit   = $products->sum('profit');
    $total_discount = $products->sum('discount');

    return view('reports.stock', compact('products', 'total_stock_value', 'total_profit', 'total_discount'));
}




    // ----------------- CREATE SALE -----------------
    public function createSale()
    {
        $products = Product::orderBy('name')->get();
        return view('transactions.sales.create', compact('products'));
    }

    public function storeSale(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'unit_price' => 'nullable|numeric|min:0',
            'discount'   => 'nullable|numeric|min:0',
            'notes'      => 'nullable|string',
        ]);

        $product = Product::findOrFail($data['product_id']);

        if ($product->quantity < $data['quantity']) {
            return back()->withInput()->withErrors(['quantity' => 'Not enough stock for this product.']);
        }

        $data['unit_price'] = $data['unit_price'] ?? $product->selling_price;
        $data['unit_cost']  = $product->cost_price;
        $data['type']       = StockTransaction::TYPE_OUT;
        $data['discount']   = $data['discount'] ?? 0;
        $data['is_closed']  = false;

        StockTransaction::create($data);

        $product->quantity -= $data['quantity'];
        $product->save();

        return redirect()->route('transactions.index')->with('success', 'Sale recorded.');
    }

    // ----------------- CREATE PURCHASE -----------------
    public function createPurchase()
    {
        $products = Product::orderBy('name')->get();
        return view('transactions.purchases.create', compact('products'));
    }

    public function storePurchase(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'unit_cost'  => 'nullable|numeric|min:0',
            'notes'      => 'nullable|string',
        ]);

        $product = Product::findOrFail($data['product_id']);

        $data['unit_cost']  = $data['unit_cost'] ?? $product->cost_price;
        $data['unit_price'] = $product->selling_price;
        $data['type']       = StockTransaction::TYPE_IN;
        $data['discount']   = 0; // no discount on purchase
        $data['is_closed']  = false;

        StockTransaction::create($data);

        $product->quantity += $data['quantity'];
        $product->save();

        return redirect()->route('transactions.index')->with('success', 'Purchase recorded.');
    }

    // ----------------- TRANSACTIONS LIST -----------------
    public function index()
    {
        $transactions = StockTransaction::with('product')->latest()->paginate(30);
        return view('transactions.index', compact('transactions'));
    }

    public function show(StockTransaction $transaction)
    {
        return view('transactions.show', compact('transaction'));
    }

    // ----------------- CLOSE SALES -----------------
 public function closeSales()
{
    $today = Carbon::today();

    // Get all unclosed sales for today
    $transactions = StockTransaction::whereDate('created_at', $today)
        ->where('type', StockTransaction::TYPE_OUT)
        ->where('is_closed', false)
        ->with('product')
        ->get();

    if ($transactions->isEmpty()) {
        return back()->with('info', 'No open sales to close for today.');
    }

    // Close transactions first
    foreach ($transactions as $t) {
        $t->is_closed = true;
        $t->closed_at = now();
        $t->save();
    }

    // Totals
    $transactionsCount = $transactions->count();
    $totalAmount = 0;
    $totalDiscount = 0;
    $totalProfit = 0;

    // Create daily close header
    $dailyClose = DailySalesClose::create([
        'date' => $today,
        'transactions_count' => $transactionsCount,
        'total_amount' => 0,
        'total_discount' => 0,
        'total_profit' => 0,
    ]);

    // Save daily details
    foreach ($transactions as $t) {
        //  Remaining stock after sale
        $inStock = $t->product->quantity ?? 0;

        $sold = $t->quantity;
        $cost = $t->product->cost_price;
        $price = $t->product->selling_price;
        $discount = $t->discount ?? 0;
        $profit = ($sold * $price) - ($sold * $cost) - $discount;

        DailySalesCloseDetail::create([
            'daily_sales_close_id' => $dailyClose->id,
            'product_name' => $t->product->name,
            'in_stock' => $inStock,
            'sold' => $sold,
            'cost_price' => $cost,
            'selling_price' => $price,
            'discount' => $discount,
            'profit' => $profit,
            'status' => 'Closed',
        ]);

        $totalAmount += $sold * $price;
        $totalDiscount += $discount;
        $totalProfit += $profit;
    }

    // Update totals in the daily close header
    $dailyClose->update([
        'total_amount' => $totalAmount,
        'total_discount' => $totalDiscount,
        'total_profit' => $totalProfit,
    ]);

    // Send summary email
    $ownerEmail = "kelvinkifunda077@gmail.com";
    Mail::to($ownerEmail)->send(new SalesClosedSummary($transactions));

    return back()->with('success', 'Today\'s sales closed, stored, and sent to owner.');
}



}
