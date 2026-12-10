{{-- Pratinjau tautan (WhatsApp, Telegram, LinkedIn, X, Facebook) --}}
@php
    $shareTitle = $shareTitle ?? config('forum.event.name');
    $shareDescription = $shareDescription ?? 'Unlocking Economic Value, Accelerating Investment & Strengthening Strategic Partnerships. Senin, 21 Desember 2026 · Hotel Borobudur Jakarta.';
@endphp
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('forum.event.name') }}">
<meta property="og:title" content="{{ $shareTitle }}">
<meta property="og:description" content="{{ $shareDescription }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:locale" content="{{ ($lang ?? 'id') === 'en' ? 'en_US' : 'id_ID' }}">
<meta property="og:image" content="{{ asset('img/og-isbf-2026.jpg') }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ config('forum.event.name') }} – Jakarta, 21 Desember 2026">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $shareTitle }}">
<meta name="twitter:description" content="{{ $shareDescription }}">
<meta name="twitter:image" content="{{ asset('img/og-isbf-2026.jpg') }}">
