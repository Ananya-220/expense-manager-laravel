@props(['title', 'amount', 'color' => 'primary'])

<div class="col-lg-6 mb-4">

    <div class="card border-left-{{ $color }} shadow h-100">

        <div class="card-body">

            <div class="text-xs font-weight-bold text-{{ $color }} text-uppercase mb-2">

                {{ $title }}

            </div>

            <div class="h4 font-weight-bold text-gray-800">

                {{ $amount }}

            </div>

        </div>

    </div>

</div>
