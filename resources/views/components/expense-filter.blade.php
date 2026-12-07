<div class="d-flex justify-content-end mb-3">

    <form action="#" method="GET" class="d-flex align-items-center gap-2">

        <select name="category" class="form-select" style="width:160px;">
            <option>All Categories</option>
            <option>Food</option>
            <option>Travel</option>
            <option>Shopping</option>
        </select>

        <select name="payment" class="form-select" style="width:190px;">
            <option>All Payment Modes</option>
            <option>Cash</option>
            <option>UPI</option>
            <option>Card</option>
        </select>

        <select name="month" class="form-select" style="width:170px;">
            <option>Select Month</option>

            @for ($i = 1; $i <= 12; $i++)
                <option>{{ date('F', mktime(0, 0, 0, $i, 1)) }}</option>
            @endfor
        </select>

        <x-button type="submit">
            Apply Filter
        </x-button>

        <a href="#" class="btn btn-secondary">
            Reset
        </a>

    </form>

</div>
