@props(['label', 'name', 'type' => 'text', 'placeholder' => '' , 'value' => ''])

<div class="mb-3">  

    <label class="form-label">{{ $label }}</label>

    <input type="{{ $type }}" name="{{ $name }}" value="{{ $value ?? old($name) }}"
        placeholder="{{ $placeholder }}" class="form-control form-control-user">

    @error($name)
        <span class="text-danger">{{ $message }}</span>
    @enderror

</div>
