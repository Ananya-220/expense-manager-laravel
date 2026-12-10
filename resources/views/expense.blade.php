<x-layout title="BudgeIT - Expense">

    <x-page-heading>

        <x-button type="button" data-toggle="modal" data-target="#expenseModal">

            + Add Expense

        </x-button>

        <x-modal id="expenseModal" title="Add Expense">

            <form action="{{ route('expense.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="form-group row">
                    <div class="col-sm-6 mb-3 mb-sm-0">
                        <label for="exp_name">Name</label>

                        <input type="text" class="form-control @error('exp_name') is-invalid @enderror"
                            name="exp_name" id="exp_name" value="{{ old('exp_name') }}" placeholder="Expense Name">

                        @error('exp_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-sm-6">
                        <label for="amount">Amount</label>
                        <input type="number" class="form-control @error('amount') is-invalid @enderror" name="amount"
                            id="amount" value="{{ old('amount') }}" placeholder="Expense Amount">

                        @error('amount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-6">
                        <label for="payment_mode">Select Payment Mode</label>
                        <select class="form-select @error('payment_mode') is-invalid @enderror" id="payment_mode"
                            name="payment_mode">

                            <option value="">Select Payment Mode</option>
                            <option value="Cash" {{ old('payment_mode') == 'Cash' ? 'selected' : '' }}>Cash</option>
                            <option value="UPI" {{ old('payment_mode') == 'UPI' ? 'selected' : '' }}>UPI</option>
                            <option value="Card" {{ old('payment_mode') == 'Card' ? 'selected' : '' }}>Card</option>
                        </select>

                        @error('payment_mode')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-sm-6 mb-3 mb-sm-0">
                        <label for="added_date">Date</label>
                        <input type="date" class="form-control @error('added_date') is-invalid @enderror"
                            name="added_date" id="added_date" value="{{ old('added_date') }}">

                        @error('added_date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="category_id">Select Category</label>
                    <select class="form-select @error('category_id') is-invalid @enderror" id="category_id"
                        name="category_id">

                        <option value="">Select Category</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('category_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="details">Description</label>
                    <textarea class="form-control @error('details') is-invalid @enderror" name="details" id="details" rows="6"
                        placeholder="Description">{{ old('details') }}</textarea>

                    @error('details')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bill_upload">Upload Bill</label>
                    <input type="file" class="form-control @error('bill_upload') is-invalid @enderror"
                        name="bill_upload" id="bill_upload" style="height:38px;">

                    @error('bill_upload')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="text-end">

                    <x-button type="submit">

                        Add Expense

                    </x-button>

                </div>

            </form>

        </x-modal>

    </x-page-heading>

    <div class="row">

        <x-stat-card title="Total Expense" amount="₹ {{ $totalExpense }}" color="success" />

    </div>

    <x-table-card title="Expenses Table" tableId="expenseTable">

        <x-expense-filter :categories="$categories" />

        <table class="table table-bordered datatable">

            <thead align="center">
                <tr>
                    <th>Sr No.</th>
                    <th>Date</th>
                    <th>Expense</th>
                    <th>Category</th>
                    <th>Payment Mode</th>
                    <th>Amount</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody align="center">
                @forelse ($expenses as $key => $expense)
                    <tr>
                        <th scope="row">{{ $key + 1 }}</th>
                        <td>{{ $expense->added_date->format('d-m-Y') }}</td>
                        <td>{{ $expense->exp_name }}</td>
                        <td>{{ $expense->category->name }}</td>
                        <td class="text-center align-middle">
                            <x-badge text="{{ $expense->payment_mode }}" />
                        </td>
                        <td>₹ {{ $expense->amount }}</td>
                        <td class="table-data align-top" align="center">
                            <div class="d-grid gap-2 mx-auto d-md-block">
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                    data-target="#viewModal{{ $expense->id }}"><svg xmlns="http://www.w3.org/2000/svg"
                                        width="16" height="16" fill="currentColor" class="bi bi-eye-fill"
                                        viewBox="0 0 16 16">
                                        <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" />
                                        <path
                                            d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7" />
                                    </svg>
                                </button>

                                <x-modal id="viewModal{{ $expense->id }}" title="Expense Details">

                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="40%">Expense Name</th>
                                            <td>{{ $expense->exp_name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Date</th>
                                            <td>{{ $expense->added_date->format('d-m-Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Category</th>
                                            <td>{{ $expense->category->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Payment Mode</th>
                                            <td>{{ $expense->payment_mode }}</td>
                                        </tr>
                                        <tr>
                                            <th>Amount</th>
                                            <td>₹ {{ $expense->amount }}</td>
                                        </tr>
                                        <tr>
                                            <th>Description</th>
                                            <td>{{ $expense->details }}</td>
                                        </tr>
                                        <tr>
                                            <th>Bill Uploaded</th>
                                            <td>
                                                @if ($expense->bill_upload)
                                                    <a href="{{ asset('bills/' . $expense->bill_upload) }}"
                                                        target="_blank">
                                                        <img src="{{ asset('bills/' . $expense->bill_upload) }}"
                                                            class="img-thumbnail" width="250">
                                                    </a>
                                                @else
                                                    <span class="text-danger">
                                                        No Bill Uploaded
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>

                                    <div class="text-end">

                                        <x-button type="button" class="btn btn-danger" data-dismiss="modal">

                                            Close

                                        </x-button>

                                    </div>

                                </x-modal>

                                <x-button type="button" class="btn btn-success btn-sm" data-toggle="modal"
                                    data-target="#editExpense{{ $expense->id }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                                        <path
                                            d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325" />
                                    </svg>
                                </x-button>

                                <x-button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                    data-target="#deleteExpense{{ $expense->id }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                                        <path
                                            d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5" />
                                    </svg>
                                </x-button>

                            </div>
                        </td>
                    </tr>

                    <x-modal id="editExpense{{ $expense->id }}" title="Edit Expense">

                        <form action="{{ route('expense.update', $expense->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group row">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <label for="edit_exp_name{{ $expense->id }}">Name</label>
                                    <input type="text" class="form-control" name="exp_name"
                                        id="edit_exp_name{{ $expense->id }}" value="{{ $expense->exp_name }}"
                                        placeholder="Expense Name">
                                </div>

                                <div class="col-sm-6">
                                    <label for="edit_amount{{ $expense->id }}">Amount</label>
                                    <input type="number" class="form-control" name="amount"
                                        id="edit_amount{{ $expense->id }}" value="{{ $expense->amount }}"
                                        placeholder="Expense Amount">
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label for="edit_payment_mode{{ $expense->id }}">Select Payment Mode</label>
                                    <select class="form-select" id="edit_payment_mode{{ $expense->id }}"
                                        name="payment_mode">
                                        <option value="">Select Payment Mode</option>
                                        <option value="Cash"
                                            {{ $expense->payment_mode == 'Cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="UPI"
                                            {{ $expense->payment_mode == 'UPI' ? 'selected' : '' }}>UPI</option>
                                        <option value="Card"
                                            {{ $expense->payment_mode == 'Card' ? 'selected' : '' }}>Card</option>
                                    </select>
                                </div>

                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <label for="edit_added_date{{ $expense->id }}">Date</label>
                                    <input type="date" class="form-control" name="added_date"
                                        id="edit_added_date{{ $expense->id }}"
                                        value="{{ $expense->added_date->format('Y-m-d') }}">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="edit_category_id{{ $expense->id }}">Select Category</label>
                                <select class="form-select" id="edit_category_id{{ $expense->id }}"
                                    name="category_id">
                                    <option value="">Select Category</option>

                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $expense->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="edit_details{{ $expense->id }}">Description</label>
                                <textarea class="form-control" name="details" id="edit_details{{ $expense->id }}" rows="4">{{ $expense->details }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="edit_bill_upload{{ $expense->id }}">Upload Bill</label>
                                <input type="file" class="form-control" name="bill_upload"
                                    id="edit_bill_upload{{ $expense->id }}" style="height: 38px;">
                            </div>

                            @if ($expense->bill_upload)
                                <div>
                                    <p>Current bill:</p>

                                    <img src="{{ asset('bills/' . $expense->bill_upload) }}" width="150">

                                    <div class="form-check mt-2">
                                        <input type="checkbox" name="remove_bill" value="1"
                                            class="form-check-input">

                                        <label class="form-check-label">
                                            Remove current bill
                                        </label>
                                    </div>

                                </div>
                            @endif

                            <div class="text-end">
                                <x-button type="submit">
                                    Update Expense
                                </x-button>
                            </div>
                        </form>

                    </x-modal>

                    <x-modal id="deleteExpense{{ $expense->id }}" title="Delete Expense">

                        <p>Are you sure you want to delete this expense?</p>

                        <p><strong>{{ $expense->exp_name }}</strong> - ₹ {{ $expense->amount }}</p>

                        <form action="{{ route('expense.destroy', $expense->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <div class="d-flex justify-content-end gap-2">
                                <x-button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    Cancel
                                </x-button>

                                <x-button type="submit" class="btn btn-danger">
                                    Delete
                                </x-button>
                            </div>
                        </form>

                    </x-modal>

                @empty
                    <tr>
                        <td colspan="7" align="center">No Records Found</td>
                    </tr>
                @endforelse


            </tbody>

        </table>

    </x-table-card>

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                let modal = document.getElementById('expenseModal');

                if (modal) {
                    let expenseModal = new bootstrap.Modal(modal);
                    expenseModal.show();
                }
            });
        </script>
    @endif

</x-layout>
