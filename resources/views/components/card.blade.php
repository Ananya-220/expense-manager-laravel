@props(['title', 'color' => 'primary'])

<div class="card shadow">

    <div class="card-header bg-{{ $color }} text-white">
        <h4 class="mb-0">{{ $title }}</h4>
    </div>

    <div class="card-body">
        {{ $slot }}
    </div>

</div>
