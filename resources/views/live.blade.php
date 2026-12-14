@extends('layouts.public')

@php
    $li = $lang === 'en' ? 1 : 0;
    $event = config('forum.event');
@endphp

@section('title', __('live.page_title'))

@section('lang_switch')
  <nav class="inline-flex rounded-full border border-slate-200 bg-slate-100 p-0.5 text-xs font-bold" aria-label="Bahasa / Language">
    <a href="{{ route('live', ['lang' => 'id']) }}" hreflang="id" @if($lang === 'id') aria-current="true" @endif class="rounded-full px-3 py-1 {{ $lang === 'id' ? 'bg-brand-blue text-white' : 'text-slate-500' }}">ID</a>
    <a href="{{ route('live', ['lang' => 'en']) }}" hreflang="en" @if($lang === 'en') aria-current="true" @endif class="rounded-full px-3 py-1 {{ $lang === 'en' ? 'bg-brand-blue text-white' : 'text-slate-500' }}">EN</a>
  </nav>
@endsection

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
  <a href="{{ route('landing') }}" class="text-xs font-semibold text-brand-blue hover:underline">{{ __('live.back') }}</a>

  <h1 class="mt-4 font-display text-2xl sm:text-3xl font-extrabold text-brand-navy">{{ __('live.heading') }}</h1>
  <p class="mt-2 text-sm text-slate-600">{{ $event['date'][$li] }} · {{ $event['time'][$li] }} · {{ $event['venue'] }}</p>

  <div class="mt-6 flex flex-col lg:flex-row gap-6 items-start">
    <section class="w-full lg:flex-1 min-w-0 space-y-3">
      <div class="aspect-video w-full overflow-hidden rounded-2xl bg-brand-deep">
        <iframe class="h-full w-full" src="https://www.youtube.com/embed/{{ $youtubeId }}" width="1280" height="720" title="{{ __('live.player_title') }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
      </div>
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 rounded-xl bg-white border border-slate-200 px-4 py-3">
        <p class="text-sm text-slate-600">{{ __('live.fallback') }}</p>
        <a href="{{ $watchUrl }}" target="_blank" rel="noopener" class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl bg-brand-blue hover:bg-brand-kvdeep px-5 text-sm font-bold text-white shrink-0">
          {{ __('live.watch_on_youtube') }}
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6"/><path d="M20 4l-9 9"/><path d="M19 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h5"/></svg>
          <span class="sr-only">{{ __('live.new_tab') }}</span>
        </a>
      </div>
    </section>

    @if($agendaItems->isNotEmpty())
      <aside class="w-full lg:w-[22rem] shrink-0 rounded-2xl bg-white border border-slate-200 p-5" aria-labelledby="live-agenda">
        <h2 id="live-agenda" class="font-display text-lg font-extrabold text-brand-navy">{{ __('live.agenda') }}</h2>
        <ol class="mt-3 divide-y divide-slate-100 text-sm">
          @foreach($agendaItems as $agendaItem)
            <li class="flex gap-3 py-2.5">
              <span class="w-[6.5rem] shrink-0 tabular-nums text-slate-500">{{ $agendaItem->text('time', $lang) }}</span>
              <span class="min-w-0 text-slate-800">{{ $agendaItem->text('title', $lang) }}</span>
            </li>
          @endforeach
        </ol>
      </aside>
    @endif
  </div>

  <p class="mt-8 text-xs text-slate-500">{{ __('live.contact', ['email' => $event['contact_email'], 'phone' => $event['contact_phone']]) }}</p>
</div>
@endsection
