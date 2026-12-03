@extends('emails.layout')

@section('body')
    @php($greetName = $invitation->usesShortForm() && $invitation->aide_name ? $invitation->aide_name : $invitation->full_name)
    <p style="margin:0 0 14px;">{{ __('email.greeting', ['name' => $greetName], $lang) }}</p>
    <p style="margin:0;">
        {{ __('rsvp.email_body.' . $invitation->rsvp_status, [
            'name' => $invitation->full_name,
            'rep' => $invitation->rep_name,
            'rep_title' => $invitation->rep_job_title,
        ], $lang) }}
    </p>
    @if($invitation->rsvp_status !== 'tidak_hadir' && $invitation->attendance_mode === 'daring')
        <p style="margin:14px 0 0;"><strong>{{ __('rsvp.online_note', [], $lang) }}</strong></p>
    @endif
    @if($invitation->rsvp_status === 'tidak_hadir' && $invitation->wants_materials)
        <p style="margin:14px 0 0;">{{ __('rsvp.email_materials', [], $lang) }}</p>
    @endif
    @include('emails.partials.companion-link')
@endsection
