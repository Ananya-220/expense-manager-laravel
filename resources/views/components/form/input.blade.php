@props(['label', 'name', 'id' => null, 'type' => 'text', 'placeholder' => '', 'value' => '' , 'page' => null])

<div class="mb-3">

    <label class="form-label">{{ $label }}</label>

    @if ($type === 'password' && ($page === 'login' || $page === 'register'))
        <div class="position-relative">

            <input id="{{ $id ?? $name }}" type="{{ $type }}" name="{{ $name }}"
                value="{{ $value ?? old($name) }}" placeholder="{{ $placeholder }}"
                class="form-control form-control-user pe-5">

            <span class="toggle-password" data-target="{{ $name }}">
                <i class="fas fa-eye"></i>
            </span>

        </div>
    @else
        <input id="{{ $id ?? $name }}" type="{{ $type }}" name="{{ $name }}"
            value="{{ $value ?? old($name) }}" placeholder="{{ $placeholder }}"
            class="form-control form-control-user">
    @endif

    @error($name)
        <span class="text-danger">{{ $message }}</span>
    @enderror

</div>
