@extends('layouts.public')

@php
    $li = $lang === 'en' ? 1 : 0;
    $pick = fn (array $list): array => array_map(fn (array $labels): string => $labels[$li], $list);
    // text-base di HP: kolom di bawah 16px membuat iPhone zoom otomatis saat diketuk
    $input = 'w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm text-slate-800 focus:border-brand-blue focus:outline-none focus:ring-2 focus:ring-brand-blue/30 aria-[invalid=true]:border-rose-500';
    $origin = old('company_origin', request('origin', $lang === 'en' ? 'luar_negeri' : 'indonesia'));
@endphp

@section('title', __('form.page_title.' . $type))

@section('lang_switch')
  <nav class="inline-flex rounded-full border border-slate-200 bg-slate-100 p-0.5 text-xs font-bold" aria-label="Bahasa / Language">
    <a href="{{ route('daftar.show', ['type' => $type, 'lang' => 'id']) }}" data-lang-switch class="rounded-full px-3 py-1 {{ $lang === 'id' ? 'bg-brand-blue text-white' : 'text-slate-500' }}">ID</a>
    <a href="{{ route('daftar.show', ['type' => $type, 'lang' => 'en']) }}" data-lang-switch class="rounded-full px-3 py-1 {{ $lang === 'en' ? 'bg-brand-blue text-white' : 'text-slate-500' }}">EN</a>
  </nav>
@endsection

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-10">
  <a href="{{ route('landing') }}#register" class="text-xs font-semibold text-brand-blue hover:underline">{{ __('form.back') }}</a>

  <h1 class="mt-4 font-display text-2xl sm:text-3xl font-extrabold text-brand-navy">{{ __('form.page_title.' . $type) }}</h1>
  <p class="mt-2 text-sm text-slate-600">{{ __('form.page_intro.' . $type) }}</p>
  <p class="mt-1 text-xs text-slate-500">{{ __('form.required_note') }}</p>

  @if($companionHost && ! $companionTakenBy)
    <div class="mt-6 rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900" role="note">
      {{ __('form.companion_banner', ['guest' => $companionHost->attendeeLabel($lang), 'organization' => $companionHost->organization]) }}
    </div>
  @elseif($companionHost)
    <div class="mt-6 rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900" role="note">
      {{ __('form.companion_taken', ['guest' => $companionHost->attendeeLabel($lang), 'name' => $companionTakenBy]) }}
    </div>
  @elseif($pendingCompanionToken && $pendingTakenBy)
    <div class="mt-6 rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900" role="note">
      {{ __('form.companion_pending_taken', ['name' => $pendingTakenBy]) }}
    </div>
  @elseif($pendingCompanionToken)
    <div class="mt-6 rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900" role="note">
      {{ __('form.companion_pending_banner') }}
    </div>
  @endif

  @if($errors->any())
    <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" role="alert">
      <p class="font-semibold">{{ __('form.errors_title') }}</p>
      <ul class="mt-1 list-disc pl-5">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('daftar.store', ['type' => $type, 'lang' => $lang]) }}" id="registrationForm"
    class="mt-6 space-y-6 rounded-2xl border border-slate-200 bg-white p-5 sm:p-8 shadow-sm">
    @csrf
    <input type="hidden" name="form_token" value="{{ $formToken }}">
    @if($companionHost || $pendingCompanionToken)
      <input type="hidden" name="companion_token" value="{{ $companionHost?->token ?? $pendingCompanionToken }}">
    @endif
    {{-- Honeypot: disembunyikan dari manusia, sering diisi bot --}}
    <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
      <label for="fax_number">Fax</label>
      <input type="text" name="fax_number" id="fax_number" tabindex="-1" autocomplete="off">
    </div>

    @if($type === 'investor')
      <x-form.radio-group name="company_origin" :label="__('form.company_origin')" required :checked="$origin"
        :hint="$lang === 'id' ? __('form.origin_overseas_hint') : null"
        :options="['indonesia' => __('form.origin_indonesia'), 'luar_negeri' => __('form.origin_overseas')]" />
    @endif

    <x-form.field name="full_name" :label="__('form.full_name')" required :hint="__('form.full_name_hint')">
      <input type="text" name="full_name" id="full_name" aria-describedby="full_name-hint" value="{{ old('full_name') }}" required maxlength="150" autocomplete="name" class="{{ $input }}">
    </x-form.field>

    <x-form.field name="job_title" :label="__('form.job_title')" required>
      <input type="text" name="job_title" id="job_title" value="{{ old('job_title') }}" required maxlength="150" autocomplete="organization-title" class="{{ $input }}">
    </x-form.field>

    @if($type === 'media')
      <x-form.field name="media_name" :label="__('form.media_name')" required>
        <input type="text" name="media_name" id="media_name" autocomplete="organization" value="{{ old('media_name') }}" required maxlength="150" class="{{ $input }}">
      </x-form.field>
    @else
      <x-form.field name="organization" :label="$type === 'investor' ? __('form.company') : __('form.organization')" required>
        <input type="text" name="organization" id="organization" value="{{ old('organization', $companionHost?->organization) }}" required maxlength="200" autocomplete="organization" class="{{ $input }}">
      </x-form.field>
    @endif

    <x-form.field name="email" :label="__('form.email')" required :hint="__('form.email_hint')">
      <input type="email" name="email" id="email" aria-describedby="email-hint" spellcheck="false" autocapitalize="off" value="{{ old('email') }}" required maxlength="150" autocomplete="email" class="{{ $input }}">
    </x-form.field>

    <x-form.field name="phone" :label="__('form.phone')" required :hint="__('form.phone_hint')">
      <input type="tel" name="phone" id="phone" aria-describedby="phone-hint" value="{{ old('phone') }}" required maxlength="30" autocomplete="tel" placeholder="+62 812 3456 7890" class="{{ $input }}">
    </x-form.field>

    <x-form.radio-group name="email_lang" :label="__('form.email_lang')" required :checked="$lang"
      :options="['id' => 'Bahasa Indonesia', 'en' => 'English']" />

    @if($type === 'investor')
      <x-form.field name="company_website" :label="__('form.company_website')" required>
        <input type="url" name="company_website" id="company_website" spellcheck="false" autocomplete="url" value="{{ old('company_website') }}" required maxlength="255" placeholder="{{ $lang === 'en' ? 'https://company.com' : 'https://perusahaan.com' }}" class="{{ $input }}">
      </x-form.field>

      <x-form.field name="linkedin_url" :label="__('form.linkedin')" optional>
        <input type="url" name="linkedin_url" id="linkedin_url" spellcheck="false" autocomplete="url" value="{{ old('linkedin_url') }}" maxlength="255" placeholder="https://www.linkedin.com/company/…" class="{{ $input }}">
      </x-form.field>

      <x-form.field name="business_sector" :label="__('form.business_sector')" required>
        <select name="business_sector" id="business_sector" required class="{{ $input }}">
          <option value="">{{ __('form.select') }}</option>
          @foreach($pick($options['business_sectors']) as $value => $text)
            <option value="{{ $value }}" @selected(old('business_sector') === $value)>{{ $text }}</option>
          @endforeach
        </select>
      </x-form.field>

      <x-form.radio-group name="attendance_type" :label="__('form.attendance_type')" required checked="luring"
        :options="['luring' => __('form.attendance_luring'), 'daring' => __('form.attendance_daring')]" />

      <x-form.radio-group name="is_operating_in_indonesia" :label="__('form.operating_in_indonesia')" required
        :options="['ya' => __('form.yes'), 'belum' => __('form.not_yet')]" />

      <fieldset>
        <legend class="block text-sm font-semibold text-slate-800">{{ __('form.interested_sezs') }} <span class="font-normal text-slate-500">({{ __('form.optional') }})</span></legend>
        <p class="mt-0.5 text-xs text-slate-500">{{ __('form.interested_sezs_hint') }}</p>
        <div class="mt-2 grid gap-1.5 sm:grid-cols-2">
          @foreach($options['special_economic_zones'] as $sez)
            <label class="flex items-start gap-2 text-sm">
              <input type="checkbox" name="interested_sezs[]" value="{{ $sez }}" class="mt-0.5 rounded text-brand-blue focus:ring-brand-blue"
                @checked(in_array($sez, old('interested_sezs', []), true))>
              <span>{{ $sez }}</span>
            </label>
          @endforeach
        </div>
        @error('interested_sezs')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
      </fieldset>
    @endif

    @if($type === 'media')
      <x-form.radio-group name="media_type" :label="__('form.media_type')" required :options="$pick($options['media_types'])" />

      <x-form.field name="media_desk" :label="__('form.media_desk')" required :hint="__('form.media_desk_hint')">
        <input type="text" name="media_desk" id="media_desk" aria-describedby="media_desk-hint" autocomplete="off" value="{{ old('media_desk') }}" required maxlength="100" class="{{ $input }}">
      </x-form.field>
    @endif

    @if($type === 'umum')
      <x-form.field name="category_type" :label="__('form.institution_type')" required>
        <select name="category_type" id="category_type" required class="{{ $input }}">
          <option value="">{{ __('form.select') }}</option>
          @foreach($pick($options['institution_types']) as $value => $text)
            <option value="{{ $value }}" @selected(old('category_type') === $value)>{{ $text }}</option>
          @endforeach
        </select>
      </x-form.field>
    @endif

    @if(in_array($type, ['umum', 'media'], true))
      <x-form.field name="country" :label="__('form.country')" required>
        <select name="country" id="country" autocomplete="country" required class="{{ $input }}">
          {{-- Formulir EN umumnya diisi dari luar negeri: jangan langsung terpilih Indonesia --}}
          <option value="">{{ __('form.select') }}</option>
          @foreach($pick($options['countries']) as $code => $text)
            <option value="{{ $code }}" @selected(old('country', $lang === 'en' ? '' : 'ID') === $code)>{{ $text }}</option>
          @endforeach
        </select>
      </x-form.field>
    @endif

    @if($type === 'umum')
      <x-form.field name="info_source" :label="__('form.info_source')" optional>
        <select name="info_source" id="info_source" class="{{ $input }}">
          <option value="">{{ __('form.select') }}</option>
          @foreach($pick($options['info_sources']) as $value => $text)
            <option value="{{ $value }}" @selected(old('info_source') === $value)>{{ $text }}</option>
          @endforeach
        </select>
      </x-form.field>
    @endif

    <div class="space-y-3 border-t border-slate-200 pt-6">
      <label class="flex items-start gap-3 text-sm">
        <input type="checkbox" name="consent" value="1" required class="mt-0.5 rounded text-brand-blue focus:ring-brand-blue" @checked(old('consent'))>
        <span>{{ __('form.consent') }} <span class="text-rose-600">*</span></span>
      </label>
      @error('consent')<p class="text-xs font-medium text-rose-600">{{ $message }}</p>@enderror

      @if($type !== 'media')
        <label class="flex items-start gap-3 text-sm text-slate-600">
          <input type="checkbox" name="agrees_future_contact" value="1" class="mt-0.5 rounded text-brand-blue focus:ring-brand-blue" @checked(old('agrees_future_contact'))>
          <span>{{ __('form.future_contact') }} <span class="text-slate-500">({{ __('form.optional') }})</span></span>
        </label>
      @endif
      @error('form_token')<p class="text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <button type="submit" id="submitButton" class="w-full rounded-xl bg-brand-blue px-5 py-3.5 transition-colors text-sm font-bold text-white shadow-md hover:bg-brand-kvdeep disabled:opacity-60">
      {{ __('form.submit') }}
    </button>
  </form>
</div>

<script>
  // Hubungkan pesan error ke kolomnya (ditambahkan, tidak menimpa petunjuk) lalu fokus ke kolom pertama yang bermasalah
  (function () {
    const errors = document.querySelectorAll('[data-field-error]');
    errors.forEach(function (error) {
      document.querySelectorAll('[name="' + error.dataset.fieldError + '"], [name="' + error.dataset.fieldError + '[]"]').forEach(function (field) {
        const describedBy = (field.getAttribute('aria-describedby') || '').split(' ').filter(Boolean);
        if (!describedBy.includes(error.id)) { describedBy.push(error.id); }
        field.setAttribute('aria-invalid', 'true');
        field.setAttribute('aria-describedby', describedBy.join(' '));
      });
    });
    const first = errors.length ? document.querySelector('[aria-invalid="true"]') : null;
    if (first) { first.focus(); }
  })();

  const form = document.getElementById('registrationForm');
  const button = document.getElementById('submitButton');
  const buttonLabel = button.textContent;
  let isDirty = false;
  form.addEventListener('input', function () { isDirty = true; });

  // Cegah kirim ganda saat koneksi lambat
  form.addEventListener('submit', function () {
    isDirty = false;
    button.disabled = true;
    button.textContent = {{ \Illuminate\Support\Js::from(__('form.submitting')) }};
  });
  // Kembali lewat tombol Back browser: tombol kirim aktif lagi
  window.addEventListener('pageshow', function () {
    button.disabled = false;
    button.textContent = buttonLabel;
  });

  // Ganti bahasa memuat ulang formulir: ingatkan bila sudah ada isian
  document.querySelectorAll('[data-lang-switch]').forEach(function (link) {
    link.addEventListener('click', function (event) {
      if (isDirty && !window.confirm({{ \Illuminate\Support\Js::from(__('form.lang_switch_confirm')) }})) {
        event.preventDefault();
      }
    });
  });

  @if($type === 'investor' && $lang === 'id')
    // Investor luar negeri: pindah ke formulir bahasa Inggris
    document.querySelectorAll('input[name="company_origin"]').forEach(function (radio) {
      radio.addEventListener('change', function () {
        if (this.value === 'luar_negeri') {
          window.location.href = {{ \Illuminate\Support\Js::from(route('daftar.show', ['type' => 'investor', 'lang' => 'en', 'origin' => 'luar_negeri'])) }};
        }
      });
    });
  @endif
</script>
@endsection
