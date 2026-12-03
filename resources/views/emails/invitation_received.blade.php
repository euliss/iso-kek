@extends('emails.layout')

@section('body')
    <p style="margin:0 0 14px;">{{ __('email.greeting', ['name' => $invitation->contactName()], $lang) }}</p>
    <p style="margin:0;">{{ __('rsvp.received_body', ['name' => $invitation->full_name], $lang) }}</p>
    @include('emails.partials.companion-link')
@endsection
