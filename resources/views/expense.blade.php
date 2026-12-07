<x-layout title="BudgeIT - Expense">

    <x-page-heading>

        <x-button type="button" data-toggle="modal" data-target="#expenseModal">

            + Add Expense

        </x-button>

        <x-modal id="expenseModal" title="Add Expense">

            <form action="{{ route('category') }}" method="POST">

                @csrf

                <div class="form-group row">
                    <div class="col-sm-6 mb-3 mb-sm-0">
                        <label for="expenseName">Name</label>
                        <input type="text" class="form-control" name="expenseName" id="expenseName"
                            placeholder="Expense Name">
                    </div>
                    <div class="col-sm-6">
                        <label for="amount">Amount</label>
                        <input type="number" class="form-control" name="amount" id="amount"
                            placeholder="Expense Amount">

                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-6">
                        <label for="payment">Select Payment Mode</label>
                        <select class="form-select" id="payment" name="payment">
                            <option value="">Select Payment Mode</option>
                            <option value="Cash">Cash</option>
                            <option value="UPI">UPI</option>
                            <option value="Card">Card</option>
                        </select>
                    </div>
                    <div class="col-sm-6 mb-3 mb-sm-0">
                        <label for="added_date">Date</label>
                        <input type="date" class="form-control" name="added_date" id="added_date">
                    </div>
                </div>
                <div class="form-group">
                    <label for="category">Select Category</label>
                    <select class="form-select" id="category" name="category">
                        <option value="">Select Category</option>
                        <option value="travelling">Travelling</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="details">Description</label>
                    <textarea class="form-control" name="details" id="details" rows="6" placeholder="Description"></textarea>
                </div>

                <div class="form-group">
                    <label for="billUpload" class="text-dark font-weight-bold">
                        Upload Bill
                    </label>

                    <div class="custom-file">
                        <input type="file" class="custom-file-input" id="billUpload" name="billUpload">

                        <label class="custom-file-label" for="billUpload">
                            Choose file
                        </label>
                    </div>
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

        <x-stat-card title="Total Expense" amount="₹ 0" color="success" />

    </div>

    <x-table-card title="Expenses Table" tableId="expenseTable">

        <x-expense-filter />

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
                <tr>
                    <th scope="row">1</th>
                    <td>02-02-02</td>
                    <td>abc</td>
                    <td>abcd</td>
                    <td class="text-center align-middle">
                        <x-badge text="UPI" />
                    </td>
                    <td>200</td>
                    <td class="table-data align-top" align="center">
                        <div class="d-grid gap-2 mx-auto d-md-block">
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                data-target="#viewModal"><svg xmlns="http://www.w3.org/2000/svg" width="16"
                                    height="16" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
                                    <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" />
                                    <path
                                        d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7" />
                                </svg>
                            </button>

                            <x-modal id="viewModal" title="Expense Details">

                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Expense Name</th>
                                        <td>abc</td>
                                    </tr>
                                    <tr>
                                        <th>Date</th>
                                        <td>02-02-02</td>
                                    </tr>
                                    <tr>
                                        <th>Category</th>
                                        <td>abc</td>
                                    </tr>
                                    <tr>
                                        <th>Payment Mode</th>
                                        <td>UPI</td>
                                    </tr>
                                    <tr>
                                        <th>Amount</th>
                                        <td>₹ 200</td>
                                    </tr>
                                    <tr>
                                        <th>Description</th>
                                        <td>abcd</td>
                                    </tr>
                                    <tr>
                                        <th>Bill Uploaded</th>
                                        <td>
                                            <a href="{{ asset('img/logo.png') }}" target="_blank">
                                                <img src="{{ asset('img/logo.png') }}" class="img-thumbnail" width="250">
                                            </a>
                                            {{-- <span class="text-danger">No Bill Uploaded</span> --}}
                                        </td>
                                    </tr>
                                </table>

                                <div class="text-end">

                                    <x-button type="button" class="btn btn-danger" data-dismiss="modal">

                                        Close

                                    </x-button>

                                </div>

                            </x-modal>

                            <a type="button" class="btn btn-success btn-sm" href="edit_expense_form.php?id=1"
                                name="edit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                                    <path
                                        d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325" />
                                </svg>
                            </a>
                            <a type="button" class="btn btn-danger btn-sm" href="delete_expense_form.php?id=1"
                                name="delete">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                                    <path
                                        d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5" />
                                </svg>
                            </a>
                        </div>
                    </td>
                </tr>
                @if (empty(DB::table('expenses')))
                    <tr>
                        <td colspan="7" align="center">No Records Found</td>
                    </tr>
                @endif


            </tbody>

        </table>

    </x-table-card>

</x-layout>
