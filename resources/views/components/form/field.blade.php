@props(['name', 'label', 'required' => false, 'hint' => null, 'optional' => false])
<div>
  <label for="{{ $name }}" class="block text-sm font-semibold text-slate-800">
    {{ $label }}@if($required)<span class="text-rose-600"> *</span>@endif
    @if($optional)<span class="font-normal text-slate-500">({{ __('form.optional') }})</span>@endif
  </label>
  @if($hint)<p id="{{ $name }}-hint" class="mt-0.5 text-xs text-slate-500">{{ $hint }}</p>@endif
  <div class="mt-1.5">{{ $slot }}</div>
  @error($name)<p id="{{ $name }}-error" class="mt-1 text-xs font-medium text-rose-600" data-field-error="{{ $name }}">{{ $message }}</p>@enderror
</div>
