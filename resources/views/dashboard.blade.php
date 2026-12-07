<x-layout title="BudgeIT - Dashboard">

    <div class="row">

        <x-stat-card title="Today's Expense" amount="₹0" color="primary" />

        <x-stat-card title="This Month Expense" amount="₹0" color="success" />

    </div>

    <div class="row">

        <div class="col-lg-6">

            <x-info-card title="Most Used Payment Mode (This Month)">

                <table class="table table-bordered table-hover text-center">

                    <thead class="thead-light">
                        <tr>
                            <th>Sr No.</th>
                            <th>Payment Mode</th>
                            <th>Payments Made</th>
                            <th>Total Amount</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>

                            <td>1</td>

                            <td>
                                <a href="expense.php?payment=upi&month=1">
                                    UPI
                                </a>
                            </td>

                            <td>
                                <span class="badge badge-primary px-2 py-1">
                                    200
                                </span>
                            </td>

                            <td>
                                ₹ 200
                            </td>

                        </tr>

                    </tbody>

                </table>


            </x-info-card>

        </div>

        <div class="col-lg-6">

            <x-info-card title="Top 3 Categories (This Month)">

                <table class="table table-bordered table-hover text-center">

                    <thead class="thead-light">
                        <tr>

                            <th>Sr No.</th>
                            <th>Category</th>
                            <th>Used</th>
                            <th>Total</th>

                        </tr>
                    </thead>

                    <tbody>

                        <tr>

                            <td>1</td>

                            <td>
                                <a href="expense.php?payment=upi&month=1">
                                    UPI
                                </a>
                            </td>

                            <td>
                                <span class="badge badge-primary px-2 py-1">
                                    200
                                </span>
                            </td>

                            <td>
                                ₹ 200
                            </td>

                        </tr>

                    </tbody>

                </table>

                </table>

            </x-info-card>

        </div>

    </div>

    <div class="row">

        <div class="col-12">

            <x-info-card title="Expenses Overview (This Year's Expenses)">

                <table class="table table-bordered table-hover text-center">

                    <thead class="thead-light">

                        <tr>
                            <th width="50%">Month</th>
                            <th>Total Expense (₹)</th>
                        </tr>

                    </thead>

                    <tbody>

                        @for ($i = 1; $i <= 12; $i++)
                            <tr>
                                <td>{{ date('F', mktime(0, 0, 0, $i, 1)) }}</td>
                                <td>₹ 2000</td>
                            </tr>
                        @endfor

                    </tbody>

                </table>

            </x-info-card>

        </div>
    </div>

</x-layout>
