<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Today's Expense
        $todayExpense = Expense::where('user_id', $userId)
            ->whereDate('added_date', Carbon::today())
            ->sum('amount');


        // This Month Expense
        $thisMonthExpense = Expense::where('user_id', $userId)
            ->whereMonth('added_date', Carbon::now()->month)
            ->whereYear('added_date', Carbon::now()->year)
            ->sum('amount');


        // Most Used Payment Modes
        $paymentModes = Expense::where('user_id', $userId)
            ->whereMonth('added_date', Carbon::now()->month)
            ->whereYear('added_date', Carbon::now()->year)
            ->select(
                'payment_mode',
                DB::raw('COUNT(*) as total_payment'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->groupBy('payment_mode')
            ->orderByDesc('total_payment')
            ->take(3)
            ->get();


        // Top 3 Categories
        $topCategories = Expense::where('expenses.user_id', $userId)
            ->whereMonth('expenses.added_date', Carbon::now()->month)
            ->whereYear('expenses.added_date', Carbon::now()->year)
            ->join('categories', 'expenses.category_id', '=', 'categories.id')
            ->select(
                'categories.id',
                'categories.name',
                DB::raw('COUNT(expenses.id) as used'),
                DB::raw('SUM(expenses.amount) as total')
            )
            ->groupBy('categories.id', 'categories.name')   
            ->orderByDesc('total')
            ->take(3)
            ->get();


        // Yearly Expense
        $monthlyExpenses = Expense::where('user_id', $userId)
            ->whereYear('added_date', Carbon::now()->year)
            ->select(
                DB::raw('MONTH(added_date) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('month')
            ->get()
            ->keyBy('month');


        return view('dashboard', compact('todayExpense', 'thisMonthExpense', 'paymentModes', 'topCategories', 'monthlyExpenses'));
    }

    public function destroy()
    {
        Auth::logout();

        request()->session()->invalidate();

        request()->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged Out Successfully!');
    }
}
