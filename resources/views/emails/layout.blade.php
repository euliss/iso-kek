@php($event = config('forum.event'))
@php($langIndex = ($lang ?? 'id') === 'en' ? 1 : 0)
<!DOCTYPE html>
<html lang="{{ $lang ?? 'id' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ $event['name'] }}</title>
</head>
<body style="margin:0; padding:24px; background-color:#f1f5f9; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color:#1e293b;">
    <div style="max-width:600px; margin:0 auto; background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">
        <div style="background:#0b1e4f; color:#ffffff; padding:26px 24px; text-align:center;">
            <div style="font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:#93c5fd; margin-bottom:4px;">{{ $event['organizer'][$langIndex] }}</div>
            <div style="font-size:20px; font-weight:700; letter-spacing:-0.3px;">INDONESIA SEZ BUSINESS FORUM 2026</div>
        </div>
        <div style="padding:28px 24px; font-size:14px; line-height:1.7; color:#334155;">
            @yield('body')

            @if($showEventDetails ?? true)
                <table role="presentation" style="width:100%; margin:22px 0 6px; border-collapse:collapse; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; font-size:13px;">
                    <tr><td colspan="2" style="padding:10px 14px 4px; font-weight:700; color:#0b1e4f;">{{ __('email.event_details', [], $lang ?? 'id') }}</td></tr>
                    <tr><td style="padding:4px 14px; color:#64748b; width:90px;">{{ __('email.date', [], $lang ?? 'id') }}</td><td style="padding:4px 14px; font-weight:600;">{{ $event['date'][$langIndex] }}</td></tr>
                    <tr><td style="padding:4px 14px; color:#64748b;">{{ __('email.time', [], $lang ?? 'id') }}</td><td style="padding:4px 14px; font-weight:600;">{{ $event['time'][$langIndex] }}</td></tr>
                    @if($isOnline ?? false)
                        <tr><td style="padding:4px 14px; color:#64748b; vertical-align:top;">{{ __('email.venue', [], $lang ?? 'id') }}</td><td style="padding:4px 14px; font-weight:600;">{{ __('email.venue_online', [], $lang ?? 'id') }}</td></tr>
                    @else
                        <tr><td style="padding:4px 14px; color:#64748b; vertical-align:top;">{{ __('email.venue', [], $lang ?? 'id') }}</td><td style="padding:4px 14px; font-weight:600;">{{ $event['venue'] }}<br><span style="font-weight:400; color:#64748b;">{{ $event['address'] }}</span></td></tr>
                    @endif
                    <tr><td style="padding:4px 14px 12px; color:#64748b;">{{ __('email.language', [], $lang ?? 'id') }}</td><td style="padding:4px 14px 12px; font-weight:600;">{{ __('email.language_value', [], $lang ?? 'id') }}</td></tr>
                </table>
            @endif

            <p style="margin:18px 0 0;">{{ __('email.contact_line', ['email' => $event['contact_email'], 'phone' => $event['contact_phone']], $lang ?? 'id') }}</p>
            @if($showClosing ?? true)
                <p style="margin:18px 0 0;">{{ __('email.closing', [], $lang ?? 'id') }}<br><strong>{{ __('email.signature', [], $lang ?? 'id') }}</strong></p>
            @endif
        </div>
        <div style="background:#f8fafc; border-top:1px solid #e2e8f0; padding:16px 24px; text-align:center; font-size:12px; color:#64748b;">
            {{ __('email.footer', [], $lang ?? 'id') }}
        </div>
    </div>
</body>
</html>
