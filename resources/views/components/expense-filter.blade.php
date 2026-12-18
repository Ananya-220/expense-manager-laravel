    @props(['categories'])

    <div class="d-flex justify-content-end mb-3">

        <div class="d-flex align-items-center gap-2">

            <select class="form-select" name="category_id" id="category_filter" style="width:160px;">
                <option value="">All Categories</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select name="payment_mode" id="payment_filter" class="form-select" style="width:190px;">
                <option value="">All Payment Modes</option>

                <option value="Cash" {{ request('payment_mode') == 'Cash' ? 'selected' : '' }}>
                    Cash
                </option>

                <option value="UPI" {{ request('payment_mode') == 'UPI' ? 'selected' : '' }}>
                    UPI
                </option>

                <option value="Card" {{ request('payment_mode') == 'Card' ? 'selected' : '' }}>
                    Card
                </option>

            </select>


            <select name="month" id="month_filter" class="form-select" style="width:150px;">

                <option value="all" {{ request('month') == 'all' ? 'selected' : '' }}>
                    All Months
                </option>

                @for ($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ request('month', now()->month) == $i ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                    </option>
                @endfor

            </select>


            <x-button type="button" id="applyExpenseFilter">
                Apply Filter
            </x-button>

            <a href="{{ route('expense.index') }}" class="btn btn-secondary">
                Reset
            </a>

        </div>

    </div>
