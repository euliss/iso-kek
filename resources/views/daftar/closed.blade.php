@extends('layouts.public')

@php($event = config('forum.event'))
@php($isMediaOnly = $mediaOnlyClosed ?? false)

@section('title', __($isMediaOnly ? 'form.media_closed_title' : 'form.closed_title'))

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-14">
  <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-10 shadow-sm">
    <h1 class="font-display text-2xl font-extrabold text-brand-navy">{{ __($isMediaOnly ? 'form.media_closed_title' : 'form.closed_title') }}</h1>
    <p class="mt-3 text-sm leading-relaxed text-slate-700">{{ __($isMediaOnly ? 'form.media_closed_body' : 'form.closed_body') }}</p>
    <dl class="mt-6 text-sm text-slate-600">
      <dt class="inline font-semibold">{{ __('form.contact') }}:</dt>
      <dd class="inline">{{ $event['contact_email'] }} · {{ $event['contact_phone'] }}</dd>
    </dl>
    <a href="{{ route('landing') }}" class="mt-8 inline-flex text-xs font-semibold text-brand-blue hover:underline">{{ __('form.back') }}</a>
  </div>
</div>
@endsection
