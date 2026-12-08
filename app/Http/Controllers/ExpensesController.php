<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpensesController extends Controller
{
    /**
     * Display all expenses
     */
    public function index()
    {
        $expenses = Expense::where('user_id', Auth::id())->with('category')->get();


        $categories = Category::where('user_id', Auth::id())->where('status', 1)->get();

        return view('expense', compact('expenses', 'categories'));
    }


    /**
     * Show create expense form
     */
    public function create()
    {
        $categories = Category::where('user_id', Auth::id())
            ->where('status', 1)
            ->get();

        return view('expense', compact('categories'));
    }


    /**
     * Store expense
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'exp_name' => 'required|string',
            'amount' => 'required|numeric',
            'payment_mode' => 'required',
            'added_date' => 'required|date',
            'bill_upload' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);


        $billPath = null;


        if ($request->hasFile('bill_upload')) {

            $file = $request->file('bill_upload');

            $filename = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('bills'), $filename);

            $billPath = $filename;
        }


        Expense::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'exp_name' => $request->exp_name,
            'amount' => $request->amount,
            'payment_mode' => $request->payment_mode,
            'details' => $request->details,
            'added_date' => $request->added_date,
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
        return view('expense', compact('expense'));
    }


    /**
     * Show edit form
     */
    public function edit(Expense $expense)
    {
        $categories = Category::where('user_id', Auth::id())
            ->where('status', 1)
            ->get();

        return view('expense', compact('expense', 'categories'));
    }


    /**
     * Update expense
     */
    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'category_id' => 'required',
            'exp_name' => 'required|string',
            'amount' => 'required|numeric',
            'payment_mode' => 'required',
            'added_date' => 'required|date',
        ]);


        $expense->update($request->all());


        return redirect()
            ->route('expense.index')
            ->with('success', 'Expense updated successfully');
    }


    /**
     * Delete expense
     */
    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()
            ->route('expense.index')
            ->with('success', 'Expense deleted successfully');
    }
}
