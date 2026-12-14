@extends('emails.layout')

@section('body')
    <p style="margin:0 0 14px;">{{ __('email.greeting', ['name' => $invitation->contactName()], $lang) }}</p>
    <p style="margin:0;">
        {{ __($isOnline && $invitation->rsvp_status === 'hadir' ? 'rsvp.email_body_online_hadir' : 'rsvp.email_body.' . $invitation->rsvp_status, [
            'name' => $invitation->full_name,
            'rep' => $invitation->rep_name,
            'rep_title' => $invitation->rep_job_title,
        ], $lang) }}
    </p>
    @if($invitation->rsvp_status !== 'tidak_hadir' && $isOnline)
        <p style="margin:14px 0 14px;"><strong>{{ $invitation->rsvp_status === 'diwakilkan' ? __('rsvp.online_note_represented', ['rep' => $invitation->rep_name], $lang) : __('rsvp.online_note', [], $lang) }}</strong></p>
        @include('emails.partials.live-link')
    @endif
    @if($invitation->rsvp_status === 'tidak_hadir' && $invitation->wants_materials)
        <p style="margin:14px 0 0;">{{ __('rsvp.email_materials', [], $lang) }}</p>
    @endif
    @include('emails.partials.companion-link')
@endsection
