<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Category;
use App\DataTables\ExpenseDataTable;
use App\Http\Requests\ExpenseRequest;
use Illuminate\Support\Facades\Auth;

class ExpensesController extends Controller
{
    /**
     * Display all expenses
     */

    public function index(ExpenseDataTable $dataTable)
    {
        $categories = Category::forUser(Auth::id())
            ->active()
            ->get();

        $totalExpense = Expense::forUser(Auth::id())
            ->inMonth(now()->month, now()->year)
            ->sum('amount');

        return $dataTable->render('expense', compact(
            'categories',
            'totalExpense'
        ));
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
