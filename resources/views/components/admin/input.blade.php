@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'placeholder' => null,
    'help' => null,
])

<label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-light-on-surface">
        {{ $label }}
        @if ($required)<span class="text-light-error" aria-hidden="true">*</span>@endif
    </span>
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        @if ($required) required @endif
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        {{ $attributes->merge(['class' => 'w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary']) }}
    >
    @if ($help)
        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $help }}</span>
    @endif
</label>
