@props(['text'])

@if ($text == 'Active')

    <span class="badge rounded-pill p-2 text-bg-success">

        {{ $text }}

    </span>

@elseif ($text == 'Inactive')

    <span class="badge rounded-pill p-2 text-bg-danger">

        {{ $text }}

    </span>

@else

    <span class="badge rounded-pill p-2 text-bg-info">

        {{ $text }}

    </span>

@endif
