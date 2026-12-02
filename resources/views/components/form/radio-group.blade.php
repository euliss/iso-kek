@props(['name', 'label', 'options', 'required' => false, 'hint' => null, 'checked' => null])
<fieldset>
  <legend class="block text-sm font-semibold text-slate-800">
    {{ $label }}@if($required)<span class="text-rose-600"> *</span>@endif
  </legend>
  @if($hint)<p id="{{ $name }}-hint" class="mt-0.5 text-xs text-slate-500">{{ $hint }}</p>@endif
  <div class="mt-2 flex flex-wrap gap-2">
    @foreach($options as $value => $text)
      <label class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm cursor-pointer has-[:checked]:border-brand-blue has-[:checked]:bg-blue-50">
        <input type="radio" name="{{ $name }}" value="{{ $value }}" class="text-brand-blue focus:ring-brand-blue" @if($hint) aria-describedby="{{ $name }}-hint" @endif
          @checked(old($name, $checked) === (string) $value) @if($required) required @endif {{ $attributes }}>
        <span>{{ $text }}</span>
      </label>
    @endforeach
  </div>
  @error($name)<p id="{{ $name }}-error" class="mt-1 text-xs font-medium text-rose-600" data-field-error="{{ $name }}">{{ $message }}</p>@enderror
</fieldset>
