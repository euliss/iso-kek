@extends('layouts.public')

@php
    $li = $lang === 'en' ? 1 : 0;
    $pick = fn (array $list): array => array_map(fn (array $labels): string => $labels[$li], $list);
    $input = 'w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-brand-blue focus:outline-none focus:ring-2 focus:ring-brand-blue/30';
    $answer = old('rsvp_status');
    $statusText = [
        'hadir' => __('rsvp.opt_hadir'),
        'diwakilkan' => __('rsvp.opt_diwakilkan'),
        'tidak_hadir' => __('rsvp.opt_tidak_hadir'),
    ];
@endphp

@section('title', __('rsvp.title'))

@section('lang_switch')
    <nav class="inline-flex rounded-full border border-slate-200 bg-slate-100 p-0.5 text-xs font-bold" aria-label="Bahasa / Language">
      <a href="{{ route('undangan.show', ['link' => $link, 'lang' => 'id']) }}" class="rounded-full px-3 py-1 {{ $lang === 'id' ? 'bg-brand-blue text-white' : 'text-slate-500' }}">ID</a>
      <a href="{{ route('undangan.show', ['link' => $link, 'lang' => 'en']) }}" class="rounded-full px-3 py-1 {{ $lang === 'en' ? 'bg-brand-blue text-white' : 'text-slate-500' }}">EN</a>
    </nav>
@endsection

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-10">
  <p class="text-xs font-bold uppercase tracking-wider text-brand-blue">Indonesia SEZ Business Forum 2026 · {{ config('forum.event.date')[$li] }}</p>
  <h1 class="mt-2 font-display text-2xl sm:text-3xl font-extrabold text-brand-navy">{{ __('rsvp.title') }}</h1>
  <p class="mt-2 text-sm text-slate-600">
    {{ $short ? __('rsvp.intro_short') : __('rsvp.intro') }}
  </p>

  @if($errors->any())
    <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" role="alert">
      <p class="font-semibold">{{ __('form.errors_title') }}</p>
      <ul class="mt-1 list-disc pl-5">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('undangan.store', ['link' => $link, 'lang' => $lang]) }}" id="rsvpForm"
    class="mt-6 space-y-8 rounded-2xl border border-slate-200 bg-white p-5 sm:p-8 shadow-sm">
    @csrf
    <input type="hidden" name="form_token" value="{{ $formToken }}">
    <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
      <label for="fax_number">Fax</label>
      <input type="text" name="fax_number" id="fax_number" tabindex="-1" autocomplete="off">
    </div>

    {{-- Data undangan --}}
    <section class="space-y-5">
      <div>
        <h2 class="font-display text-lg font-bold text-brand-navy">{{ __('rsvp.invitee_data') }}</h2>
        <p class="text-xs text-slate-500">{{ __('rsvp.invitee_data_hint') }}</p>
      </div>

      <x-form.field name="full_name" :label="__('form.full_name')" required>
        <input type="text" name="full_name" id="full_name" autocomplete="name" value="{{ old('full_name', $invitation->full_name) }}" required maxlength="150" class="{{ $input }}">
      </x-form.field>
      <x-form.field name="job_title" :label="__('form.job_title')" required>
        <input type="text" name="job_title" id="job_title" autocomplete="organization-title" value="{{ old('job_title', $invitation->job_title) }}" required maxlength="150" class="{{ $input }}">
      </x-form.field>
      <x-form.field name="organization" :label="__('form.organization')" required>
        <input type="text" name="organization" id="organization" autocomplete="organization" value="{{ old('organization', $invitation->organization) }}" required maxlength="200" class="{{ $input }}">
      </x-form.field>
      @unless($short)
        <x-form.field name="institution_type" :label="__('form.institution_type')" required>
          <select name="institution_type" id="institution_type" required class="{{ $input }}">
            <option value="">{{ __('form.select') }}</option>
            @foreach($pick($options['institution_types']) as $value => $text)
              <option value="{{ $value }}" @selected(old('institution_type', $invitation->institution_type) === $value)>{{ $text }}</option>
            @endforeach
          </select>
        </x-form.field>
      @endunless

      @unless($short)
        <x-form.field name="email" :label="__('form.email')" required :hint="__('form.email_hint')">
          <input type="email" name="email" id="email" spellcheck="false" autocapitalize="off" value="{{ old('email', $invitation->email) }}" required maxlength="150" class="{{ $input }}">
        </x-form.field>
        <x-form.field name="phone" :label="__('form.phone')" required :hint="__('form.phone_hint')">
          <input type="tel" name="phone" id="phone" autocomplete="tel" value="{{ old('phone', $invitation->phone) }}" required maxlength="30" class="{{ $input }}">
        </x-form.field>
        <x-form.radio-group name="email_lang" :label="__('form.email_lang')" required :checked="$invitation->email_lang ?: $lang"
          :options="['id' => 'Bahasa Indonesia', 'en' => 'English']" />
      @endunless
    </section>

    {{-- Kehadiran --}}
    <section class="space-y-5 border-t border-slate-200 pt-6">
      <x-form.radio-group name="rsvp_status" :label="__('rsvp.attendance')" required :checked="$answer" data-rsvp-choice
        :options="$statusText" />
    </section>

    {{-- Hadir atau Diwakilkan --}}
    @if($short)
      {{-- /und-vip: tamu hadir sebagai 1 orang; pendamping/ajudan (maks. 1) mendaftar sendiri lewat Pendaftaran Umum --}}
      <section class="border-t border-slate-200 pt-6" data-show-when="hadir diwakilkan">
        <div class="rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900">
          <p>{{ __('rsvp.companion_note') }}</p>
          <a href="{{ route('daftar.show', ['type' => 'umum', 'lang' => $lang]) }}" target="_blank" rel="noopener"
             class="mt-3 inline-flex rounded-lg bg-brand-blue px-4 py-2 text-xs font-bold text-white hover:bg-brand-kvdeep">{{ __('rsvp.companion_register_button') }}</a>
        </div>
      </section>
    @else
    <section class="space-y-5 border-t border-slate-200 pt-6" data-show-when="hadir diwakilkan">
      <x-form.field name="companions_count" :label="__('rsvp.companions_count')">
        <input type="number" name="companions_count" id="companions_count" min="0" max="10" value="{{ old('companions_count', $invitation->companions_count) }}" class="{{ $input }} max-w-[8rem]">
      </x-form.field>

      <fieldset>
        <legend class="block text-sm font-semibold text-slate-800">{{ __('rsvp.special_needs') }} <span class="font-normal text-slate-400">({{ __('form.optional') }})</span></legend>
        <div class="mt-2 space-y-1.5">
          @foreach($pick($options['special_needs']) as $value => $text)
            <label class="flex items-center gap-2 text-sm">
              <input type="checkbox" name="special_needs[]" value="{{ $value }}" class="rounded text-brand-blue focus:ring-brand-blue"
                @checked(in_array($value, old('special_needs', $invitation->special_needs ?? []), true))>
              <span>{{ $text }}</span>
            </label>
          @endforeach
        </div>
      </fieldset>
      <x-form.field name="special_needs_note" :label="__('rsvp.special_needs_note')" optional>
        <input type="text" name="special_needs_note" id="special_needs_note" value="{{ old('special_needs_note', $invitation->special_needs_note) }}" maxlength="255" class="{{ $input }}">
      </x-form.field>
    </section>

    @endif

    {{-- Diwakilkan --}}
    <section class="space-y-5 border-t border-slate-200 pt-6" data-show-when="diwakilkan">
      <div>
        <h2 class="font-display text-lg font-bold text-brand-navy">{{ __('rsvp.representative') }}</h2>
        <p class="text-xs text-slate-500">{{ __('rsvp.representative_hint') }}</p>
      </div>
      <x-form.field name="rep_name" :label="__('rsvp.rep_name')" required>
        <input type="text" name="rep_name" id="rep_name" autocomplete="off" value="{{ old('rep_name', $invitation->rep_name) }}" maxlength="150" data-required class="{{ $input }}">
      </x-form.field>
      <x-form.field name="rep_job_title" :label="__('rsvp.rep_job_title')" required>
        <input type="text" name="rep_job_title" id="rep_job_title" value="{{ old('rep_job_title', $invitation->rep_job_title) }}" maxlength="150" data-required class="{{ $input }}">
      </x-form.field>
      <x-form.field name="rep_role" :label="__('rsvp.rep_role')" required :hint="__('rsvp.rep_role_hint')">
        <input type="text" name="rep_role" id="rep_role" value="{{ old('rep_role', $invitation->rep_role) }}" maxlength="150" data-required class="{{ $input }}">
      </x-form.field>
      <x-form.field name="rep_email" :label="__('rsvp.rep_email')" required>
        <input type="email" name="rep_email" id="rep_email" spellcheck="false" autocomplete="off" value="{{ old('rep_email', $invitation->rep_email) }}" maxlength="150" data-required class="{{ $input }}">
      </x-form.field>
      <x-form.field name="rep_phone" :label="__('rsvp.rep_phone')" required :hint="__('form.phone_hint')">
        <input type="tel" name="rep_phone" id="rep_phone" autocomplete="off" value="{{ old('rep_phone', $invitation->rep_phone) }}" maxlength="30" data-required class="{{ $input }}">
      </x-form.field>
    </section>

    {{-- Tidak hadir --}}
    <section class="space-y-5 border-t border-slate-200 pt-6" data-show-when="tidak_hadir">
      <x-form.field name="decline_reason" :label="__('rsvp.decline_reason')" optional>
        <textarea name="decline_reason" id="decline_reason" rows="3" maxlength="1000" class="{{ $input }}">{{ old('decline_reason', $invitation->decline_reason) }}</textarea>
      </x-form.field>
      <label class="flex items-start gap-3 text-sm">
        <input type="checkbox" name="wants_materials" value="1" class="mt-0.5 rounded text-brand-blue focus:ring-brand-blue" @checked(old('wants_materials', $invitation->wants_materials))>
        <span>{{ __('rsvp.wants_materials') }}</span>
      </label>
    </section>

    {{-- Ajudan / protokol (di /und-vip boleh diganti kontak tamu sendiri bila tanpa ajudan) --}}
    @php($selfFilled = $short && (bool) old('self_filled'))
    <section class="space-y-5 border-t border-slate-200 pt-6" data-show-when="hadir diwakilkan{{ $short ? ' tidak_hadir' : '' }}">
      <div>
        <h2 class="font-display text-lg font-bold text-brand-navy">{{ __('rsvp.aide') }}</h2>
        <p class="text-xs text-slate-500">{{ $short ? __('rsvp.aide_hint_required') : __('rsvp.aide_hint_optional') }}</p>
      </div>
      @if($short)
        <label class="flex items-start gap-3 text-sm font-semibold text-slate-800">
          <input type="checkbox" name="self_filled" id="self_filled" value="1" class="mt-0.5 rounded text-brand-blue focus:ring-brand-blue" @checked($selfFilled)>
          <span>{{ __('rsvp.self_filled') }}</span>
        </label>
      @endif
      <div class="space-y-5" data-aide-fields>
        <x-form.field name="aide_name" :label="__('rsvp.aide_name')" :required="$short">
          <input type="text" name="aide_name" id="aide_name" autocomplete="off" value="{{ old('aide_name', $invitation->aide_name) }}" maxlength="150" @if($short && ! $selfFilled) required @endif @if($short) data-contact-required @endif class="{{ $input }}">
        </x-form.field>
        <x-form.field name="aide_phone" :label="__('rsvp.aide_phone')" :required="$short">
          <input type="tel" name="aide_phone" id="aide_phone" autocomplete="off" value="{{ old('aide_phone', $invitation->aide_phone) }}" maxlength="30" @if($short && ! $selfFilled) required @endif @if($short) data-contact-required @endif class="{{ $input }}">
        </x-form.field>
        <x-form.field name="aide_email" :label="__('rsvp.aide_email')" :required="$short">
          <input type="email" name="aide_email" id="aide_email" spellcheck="false" autocomplete="off" value="{{ old('aide_email', $invitation->aide_email) }}" maxlength="150" @if($short && ! $selfFilled) required @endif @if($short) data-contact-required @endif class="{{ $input }}">
        </x-form.field>
      </div>
      @if($short)
        <p class="text-xs text-slate-600" data-self-rep-note hidden>{{ __('rsvp.self_rep_contact_note') }}</p>
        <div class="space-y-5" data-self-fields @unless($selfFilled) hidden @endunless>
          <x-form.field name="email" :label="__('form.email')" required :hint="__('rsvp.self_contact_hint')">
            <input type="email" name="email" id="email" spellcheck="false" autocapitalize="off" autocomplete="email" value="{{ old('email') }}" maxlength="150" @if($selfFilled) required @endif data-contact-required class="{{ $input }}">
          </x-form.field>
          <x-form.field name="phone" :label="__('form.phone')" required :hint="__('form.phone_hint')">
            <input type="tel" name="phone" id="phone" autocomplete="tel" value="{{ old('phone') }}" maxlength="30" @if($selfFilled) required @endif data-contact-required class="{{ $input }}">
          </x-form.field>
        </div>
      @endif
    </section>

    <div class="space-y-3 border-t border-slate-200 pt-6">
      <label class="flex items-start gap-3 text-sm">
        <input type="checkbox" name="consent" value="1" required class="mt-0.5 rounded text-brand-blue focus:ring-brand-blue" @checked(old('consent'))>
        <span>{{ __('form.consent') }} <span class="text-rose-600">*</span></span>
      </label>
      @unless($short)
        <label class="flex items-start gap-3 text-sm text-slate-600">
          <input type="checkbox" name="agrees_future_contact" value="1" class="mt-0.5 rounded text-brand-blue focus:ring-brand-blue" @checked(old('agrees_future_contact', $invitation->agrees_future_contact))>
          <span>{{ __('form.future_contact') }} <span class="text-slate-400">({{ __('form.optional') }})</span></span>
        </label>
      @endunless
      @error('form_token')<p class="text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
    </div>

    <button type="submit" id="submitButton" class="w-full rounded-xl bg-brand-blue px-5 py-3.5 transition-colors text-sm font-bold text-white shadow-md hover:bg-brand-kvdeep disabled:opacity-60">
      {{ __('rsvp.submit') }}
    </button>
  </form>
</div>

<script>

  // Fokus ke kolom pertama yang bermasalah & tandai aria-invalid
  (function () {
    const errors = document.querySelectorAll('[data-field-error]');
    errors.forEach(function (error) {
      document.querySelectorAll('[name="' + error.dataset.fieldError + '"], [name="' + error.dataset.fieldError + '[]"]').forEach(function (field) {
        field.setAttribute('aria-invalid', 'true');
        field.setAttribute('aria-describedby', error.id);
      });
    });
    const first = errors.length ? document.querySelector('[aria-invalid="true"]') : null;
    if (first) { first.focus(); }
  })();
  // Tampilkan hanya bagian yang sesuai jawaban. Tanpa JavaScript, semua bagian tetap tampil.
  (function () {
    const form = document.getElementById('rsvpForm');
    const sections = form.querySelectorAll('[data-show-when]');

    function apply() {
      const checked = form.querySelector('input[name="rsvp_status"]:checked');
      const answer = checked ? checked.value : null;
      sections.forEach(function (section) {
        const visible = answer !== null && section.dataset.showWhen.split(' ').includes(answer);
        section.hidden = !visible;
        section.querySelectorAll('[data-required]').forEach(function (field) { field.required = visible; });
      });
    }

    form.querySelectorAll('input[name="rsvp_status"]').forEach(function (radio) {
      radio.addEventListener('change', apply);
    });
    apply();

    // /und-vip tanpa ajudan: ganti kolom ajudan dengan email & HP tamu sendiri
    const selfFilled = document.getElementById('self_filled');
    if (selfFilled) {
      const aideFields = form.querySelector('[data-aide-fields]');
      const selfFields = form.querySelector('[data-self-fields]');
      const repNote = form.querySelector('[data-self-rep-note]');
      function applyContact() {
        // Diwakilkan tanpa ajudan: kontak memakai email & HP wakil, jadi kolom kontak sendiri tidak ditanya
        const checked = form.querySelector('input[name="rsvp_status"]:checked');
        const represented = checked !== null && checked.value === 'diwakilkan';
        const askOwnContact = selfFilled.checked && !represented;
        aideFields.hidden = selfFilled.checked;
        selfFields.hidden = !askOwnContact;
        repNote.hidden = !(selfFilled.checked && represented);
        aideFields.querySelectorAll('[data-contact-required]').forEach(function (field) { field.required = !selfFilled.checked; });
        selfFields.querySelectorAll('[data-contact-required]').forEach(function (field) { field.required = askOwnContact; });
      }
      selfFilled.addEventListener('change', applyContact);
      form.querySelectorAll('input[name="rsvp_status"]').forEach(function (radio) { radio.addEventListener('change', applyContact); });
      applyContact();
    }

    form.addEventListener('submit', function () {
      const button = document.getElementById('submitButton');
      button.disabled = true;
      button.textContent = {{ \Illuminate\Support\Js::from(__('form.submitting')) }};
    });
  })();
</script>
@endsection
