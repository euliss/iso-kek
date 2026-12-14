{{-- Tombol siaran langsung untuk peserta daring: iso.kek.go.id/live diarahkan ke link yang diatur di CMS --}}
<div style="margin:0 0 14px;">
    <a href="{{ route('live') }}" style="display:inline-block; padding:10px 18px; background:#16256f; color:#ffffff; text-decoration:none; font-weight:700; border-radius:8px;">{{ __('email.live_button', [], $lang) }}</a>
    <p style="margin:8px 0 0; color:#64748b; font-size:13px;">{{ __('email.live_hint', [], $lang) }}<br><a href="{{ route('live') }}" style="color:#16256f;">{{ route('live') }}</a></p>
</div>
