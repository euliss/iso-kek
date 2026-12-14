@extends('emails.layout')

@section('body')
    <p style="margin:0 0 14px;">{{ __('email.greeting', ['name' => $invitation->rep_name], $lang) }}</p>
    <p style="margin:0 0 14px;">{{ __('rsvp.curated_body', ['name' => $invitation->full_name], $lang) }}</p>
    <table role="presentation" style="border-collapse:collapse; font-size:13px;">
        <tr><td style="padding:2px 12px 2px 0; color:#64748b;">{{ __('rsvp.curated_tier', [], $lang) }}</td><td style="padding:2px 0; font-weight:700; color:#0b1e4f;">{{ \App\Models\Invitation::tierLabel($invitation->rep_tier, $lang) }}</td></tr>
        <tr><td style="padding:2px 12px 2px 0; color:#64748b;">{{ __('rsvp.rep_role', [], $lang) }}</td><td style="padding:2px 0;">{{ $invitation->rep_role }}</td></tr>
    </table>
    @if($invitation->rsvp_status !== 'tidak_hadir' && $isOnline)
        <p style="margin:14px 0 14px;"><strong>{{ __('rsvp.online_note', [], $lang) }}</strong></p>
        @include('emails.partials.live-link')
    @endif
@endsection
