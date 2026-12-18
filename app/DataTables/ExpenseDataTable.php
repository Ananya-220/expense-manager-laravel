<?php

namespace App\DataTables;

use App\Models\Expense;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Support\Facades\Auth;

class ExpenseDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Expense> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))

            ->addIndexColumn()

            ->editColumn('amount', function ($expense) {
                return '₹ ' . number_format($expense->amount, 2);
            })

            ->editColumn('added_date', function ($expense) {
                return $expense->added_date->format('d M Y');
            })

            ->addColumn('category', function ($expense) {
                return $expense->category?->name ?? '-';
            })

            ->addColumn('action', function ($expense) {
                return view('expense.action', compact('expense'))->render();
            })

            ->rawColumns(['action'])

            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Expense>
     */
    public function query(Expense $model): QueryBuilder
    {
        $query = $model
            ->with('category')
            ->forUser(Auth::id());


        if (request()->filled('category_id')) {
            $query->where('category_id', request('category_id'));
        }


        if (request()->filled('payment_mode')) {
            $query->where('payment_mode', request('payment_mode'));
        }


        if (request('month') && request('month') !== 'all') {

            $query->whereMonth('added_date', request('month'))
                ->whereYear('added_date', now()->year);
        }


        return $query;
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('expenseTable')
            ->columns($this->getColumns())
            ->ajax([
                'url' => route('expense.index'),
                'data' => 'function(d) {

                            d.category_id = $("#category_filter").val();
                            d.payment_mode = $("#payment_filter").val();
                            d.month = $("#month_filter").val();

                        }'
            ])
            ->orderBy(0, 'asc')
            ->selectStyleSingle()
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload')
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [

            Column::computed('DT_RowIndex')
                ->title('Sr No.')
                ->searchable(false)
                ->orderable(false)
                ->addClass('text-center'),

            Column::make('added_date')
                ->title('Date'),

            Column::make('exp_name')
                ->title('Expense'),

            Column::make('category')
                ->title('Category'),

            Column::make('payment_mode')
                ->title('Payment Mode'),

            Column::make('amount')
                ->title('Amount'),

            Column::computed('action')
                ->title('Action')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->addClass('text-center'),

        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Expense_' . date('YmdHis');
    }
}
