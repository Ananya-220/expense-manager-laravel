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

        {!! $dataTable->table([
            'class' => 'table table-bordered datatable',
        ]) !!}

        <x-modal id="viewExpenseModal" title="View Expense">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label><strong>Expense Name</strong></label>
                    <p id="view_exp_name"></p>
                </div>

                <div class="col-md-6 mb-3">
                    <label><strong>Amount</strong></label>
                    <p>₹ <span id="view_amount"></span></p>
                </div>

                <div class="col-md-6 mb-3">
                    <label><strong>Category</strong></label>
                    <p id="view_category"></p>
                </div>

                <div class="col-md-6 mb-3">
                    <label><strong>Payment Mode</strong></label>
                    <p id="view_payment_mode"></p>
                </div>

                <div class="col-md-6 mb-3">
                    <label><strong>Date</strong></label>
                    <p id="view_added_date"></p>
                </div>

                <div class="col-6 mb-3">
                    <label><strong>Description</strong></label>
                    <p id="view_details"></p>
                </div>

                <div class="col-6">
                    <label><strong>Bill</strong></label><br>

                    <img id="view_bill" src="" alt="Bill" class="img-fluid rounded border"
                        style="max-height:200px; display:none;">
                    <p id="no_bill_msg" style="color: red; display: none;">No bill uploaded</p>
                </div>

            </div>

        </x-modal>

        <x-modal id="editExpenseModal" title="Edit Expense">

            <form id="editExpenseForm" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <input type="hidden" id="edit_id">

                <div class="form-group">
                    <label>Expense Name</label>
                    <input type="text" id="edit_exp_name" name="exp_name" class="form-control">
                </div>

                <div class="form-group">
                    <label>Amount</label>
                    <input type="number" step="0.01" id="edit_amount" name="amount" class="form-control">
                </div>

                <div class="form-group">
                    <label>Category</label>

                    <select id="edit_category_id" name="category_id" class="form-select">

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>
                </div>
                <div class="form-group">
                    <label>Payment Mode</label>
                    <select id="edit_payment_mode" name="payment_mode" class="form-select">
                        <option value="Cash">Cash</option>
                        <option value="UPI">UPI</option>
                        <option value="Card">Card</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" id="edit_added_date" name="added_date" class="form-control">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="edit_details" name="details" rows="5" class="form-control"></textarea>
                </div>
                <div class="form-group">
                    <label>Current Bill</label><br>
                    <img id="current_bill" src="" class="img-fluid rounded border mb-2"
                        style="max-height:200px; display:none;">
                </div>
                <div class="form-group">
                    <label>Upload New Bill</label>
                    <input type="file" name="bill_upload" class="form-control" style="height:38px;">
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="remove_bill" name="remove_bill"
                        value="1">
                    <label class="form-check-label" for="remove_bill">
                        Remove Current Bill
                    </label>
                </div>
                <div class="text-end">
                    <x-button type="submit">
                        Update Expense
                    </x-button>
                </div>
            </form>
        </x-modal>

        <x-modal id="deleteExpenseModal" title="Delete Expense">

            <p>
                Are you sure you want to delete the expense
                <strong id="deleteExpenseName"></strong>?
            </p>

            <form id="deleteExpenseForm" method="POST">

                @csrf
                @method('DELETE')

                <div class="text-end">
                    <x-button type="submit" class="btn btn-danger">
                        Delete
                    </x-button>
                </div>
            </form>
        </x-modal>

    </x-table-card>

    @push('scripts')

        {!! $dataTable->scripts() !!}

        <script src="{{ asset('js/expense.js') }}"></script>
        
    @endpush

</x-layout>
