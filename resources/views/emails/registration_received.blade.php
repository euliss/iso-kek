@extends('emails.layout')

@section('body')
    <p style="margin:0 0 14px;">{{ __('email.greeting', ['name' => $registration->full_name], $lang) }}</p>
    <p style="margin:0;">{{ __('email.received_body.' . $registration->type, [], $lang) }}</p>
@endsection
