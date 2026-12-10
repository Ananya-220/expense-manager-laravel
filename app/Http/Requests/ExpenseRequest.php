<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('user_id', $this->user()->id)
                    ->where('status', 1),
            ],

            'exp_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'payment_mode' => 'required|string',
            'added_date' => 'required|date',
            'details' => 'nullable|string' ,
            'bill_upload' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'remove_bill' => 'sometimes|boolean',
        ];
    }
}
