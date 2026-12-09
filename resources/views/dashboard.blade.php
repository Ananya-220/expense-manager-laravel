<x-layout title="BudgeIT - Dashboard">

    <div class="row">

        <x-stat-card title="Today's Expense" amount="₹ {{ $todayExpense }}" color="primary" />

        <x-stat-card title="This Month Expense" amount="₹ {{ $thisMonthExpense }}" color="success" />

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

                        @foreach ($paymentModes as $key => $mode)
                            <tr>

                                <td>{{ $key + 1 }}</td>

                                <td>
                                    <a href="{{ route('expense.index', ['payment_mode' => $mode->payment_mode]) }}">
                                        {{ $mode->payment_mode }}
                                    </a>
                                </td>

                                <td>
                                    <span class="badge badge-primary px-2 py-1">
                                        {{ $mode->total_payment }}
                                    </span>
                                </td>

                                <td>
                                    ₹ {{ $mode->total_amount }}
                                </td>

                            </tr>
                        @endforeach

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

                        @foreach ($topCategories as $key => $category)
                            <tr>

                                <td>{{ $key + 1 }}</td>

                                <td>
                                    <a href="{{ route('expense.index', ['category_id' => $category->id]) }}">
                                        {{ $category->name }}
                                    </a>
                                </td>

                                <td>
                                    <span class="badge badge-primary px-2 py-1">
                                        {{ $category->used }}
                                    </span>
                                </td>

                                <td>
                                    ₹ {{ $category->total }}
                                </td>

                            </tr>
                        @endforeach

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
                                <td>
                                    ₹ {{ $monthlyExpenses[$i]->total ?? 0 }}
                                </td>
                            </tr>
                        @endfor

                    </tbody>

                </table>

            </x-info-card>

        </div>
    </div>

</x-layout>
