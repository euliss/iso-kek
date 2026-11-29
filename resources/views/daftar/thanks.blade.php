@extends('layouts.public')

@php($event = config('forum.event'))
@php($li = $lang === 'en' ? 1 : 0)

@section('title', __('form.thanks_title'))

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-14">
  <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-10 shadow-sm">
    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-700" aria-hidden="true">
      <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    </div>

    <h1 class="mt-5 font-display text-2xl font-extrabold text-brand-navy">{{ __('form.thanks_title') }}</h1>

    @if($isDuplicate)
      <p class="mt-3 text-sm leading-relaxed text-slate-700">{{ __('form.thanks_duplicate') }}</p>
    @else
      <p class="mt-3 text-sm leading-relaxed text-slate-700">{{ __('form.thanks_body.' . $type, ['name' => $name]) }}</p>
    @endif
    <p class="mt-2 text-sm text-slate-500">{{ __('form.thanks_email_note') }}</p>

    <dl class="mt-6 grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-5 text-sm sm:grid-cols-[110px_1fr]">
      <dt class="col-span-full font-bold text-brand-navy">{{ __('form.event_details') }}</dt>
      <dt class="text-slate-500">{{ __('form.event_date') }}</dt><dd class="font-semibold">{{ $event['date'][$li] }}</dd>
      <dt class="text-slate-500">{{ __('form.event_time') }}</dt><dd class="font-semibold">{{ $event['time'][$li] }}</dd>
      <dt class="text-slate-500">{{ __('form.event_venue') }}</dt><dd class="font-semibold">{{ $event['venue'] }}<span class="block font-normal text-slate-500">{{ $event['address'] }}</span></dd>
      <dt class="text-slate-500">{{ __('form.contact') }}</dt><dd>{{ $event['contact_email'] }} · {{ $event['contact_phone'] }}</dd>
    </dl>

    <a href="{{ route('landing') }}" class="mt-8 inline-flex rounded-xl bg-brand-blue px-5 py-3 text-sm font-bold text-white hover:bg-brand-kvdeep">{{ __('form.back') }}</a>
  </div>
</div>
@endsection
