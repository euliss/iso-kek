@extends('emails.layout')

@section('body')
    @php($greetName = $invitation->usesShortForm() && $invitation->aide_name ? $invitation->aide_name : $invitation->full_name)
    <p style="margin:0 0 14px;">{{ __('email.greeting', ['name' => $greetName], $lang) }}</p>
    <p style="margin:0;">{{ __('rsvp.received_body', ['name' => $invitation->full_name], $lang) }}</p>
    @include('emails.partials.companion-link')
@endsection
