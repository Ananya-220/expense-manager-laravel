<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\ExpenseRequest;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ExpensesController extends Controller
{
    /**
     * Display all expenses
     */

    public function index(Request $request)
    {
        $categories = Category::forUser(Auth::id())
            ->active()
            ->get();

        $expenses = Expense::with('category')
            ->forUser(Auth::id());

        $totalExpense = Expense::forUser(Auth::id())
            ->inMonth(Carbon::now()->month, Carbon::now()->year)
            ->sum('amount');

        // Category Filter
        if ($request->filled('category_id')) {
            $expenses->where('category_id', $request->category_id);
        }

        // Payment Filter
        if ($request->filled('payment_mode')) {
            $expenses->where('payment_mode', $request->payment_mode);
        }

        // Month Filter
        $month = $request->input('month', now()->month);

        if ($month !== 'all') {
            $expenses->whereMonth('added_date', $month)
                ->whereYear('added_date', now()->year);
        }

        $expenses = $expenses->get();

        return view('expense', compact('expenses', 'categories', 'totalExpense'));
    }



    /**
     * Show create expense form
     */
    public function create()
    {
        //
    }


    /**
     * Store expense
     */
    public function store(ExpenseRequest $request)
    {
        $validated = $request->validated();

        $billPath = null;

        if ($request->hasFile('bill_upload')) {

            $file = $request->file('bill_upload');

            $filename = uniqid() . '_' . $file->getClientOriginalName();

            $file->move(public_path('bills'), $filename);

            $billPath = $filename;
        }

        Expense::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'exp_name' => $validated['exp_name'],
            'amount' => $validated['amount'],
            'payment_mode' => $validated['payment_mode'],
            'details' => $validated['details'] ?? null,
            'added_date' => $validated['added_date'],
            'bill_upload' => $billPath,
        ]);

        return redirect()
            ->route('expense.index')
            ->with('success', 'Expense added successfully');
    }



    /**
     * Display single expense
     */
    public function show(Expense $expense)
    {
        abort_if($expense->user_id !== Auth::id(), 403);

        $expense->load('category');

        return response()->json($expense);
    }


    /**
     * Show edit form
     */
    public function edit()
    {
        //
    }


    /**
     * Update expense
     */

    public function update(ExpenseRequest $request, Expense $expense)
    {
        abort_if($expense->user_id !== Auth::id(), 403);

        $validated = $request->validated();

        $billPath = $expense->bill_upload;

        // Remove old bill
        if (($validated['remove_bill'] ?? false) && $expense->bill_upload) {

            if (file_exists(public_path('bills/' . $expense->bill_upload))) {
                unlink(public_path('bills/' . $expense->bill_upload));
            }

            $billPath = null;
        }

        // Upload new bill
        if ($request->hasFile('bill_upload')) {

            if ($expense->bill_upload && file_exists(public_path('bills/' . $expense->bill_upload))) {

                unlink(public_path('bills/' . $expense->bill_upload));
            }

            $file = $request->file('bill_upload');

            $filename = uniqid() . '_' . $file->getClientOriginalName();

            $file->move(public_path('bills'), $filename);

            $billPath = $filename;
        }

        $expense->update([
            'category_id' => $validated['category_id'],
            'exp_name' => $validated['exp_name'],
            'amount' => $validated['amount'],
            'payment_mode' => $validated['payment_mode'],
            'details' => $validated['details'] ?? null,
            'added_date' => $validated['added_date'],
            'bill_upload' => $billPath,
        ]);

        return redirect()
            ->route('expense.index')
            ->with('success', 'Expense updated successfully');
    }

    /**
     * Delete expense
     */
    public function destroy(Expense $expense)
    {
        abort_if($expense->user_id !== Auth::id(), 403);

        if ($expense->bill_upload && file_exists(public_path('bills/' . $expense->bill_upload))) {

            unlink(public_path('bills/' . $expense->bill_upload));
        }

        $expense->delete();

        return redirect()
            ->route('expense.index')
            ->with('success', 'Expense deleted successfully');
    }
}
