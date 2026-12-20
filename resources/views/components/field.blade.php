{{-- Input teks dengan label, nilai lama (old), dan pesan error --}}
@props(['label', 'name', 'type' => 'text', 'value' => null, 'required' => true, 'hint' => null])

<div>
  <label for="{{ $name }}" class="text-sm font-semibold text-parchment">{{ $label }}</label>
  <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
         @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
         @required($required)
         {{ $attributes->merge(['class' => 'mt-2 w-full rounded-lg border border-line bg-ink px-4 py-3 text-parchment focus:border-gild focus:outline-none']) }}>
  @if ($hint)<p class="mt-1 text-xs text-bronze">{{ $hint }}</p>@endif
  @error($name)<p class="mt-1 text-sm text-red-400" role="alert">{{ $message }}</p>@enderror
</div>
