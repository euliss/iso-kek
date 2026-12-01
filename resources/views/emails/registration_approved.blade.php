@extends('emails.layout')

@section('body')
    <p style="margin:0 0 14px;">{{ __('email.greeting', ['name' => $registration->full_name], $lang) }}</p>
    <p style="margin:0 0 14px;">{{ __('email.approved_body.' . $registration->type, [], $lang) }}</p>
    @if($registration->attendance_type === 'daring')
        <p style="margin:0 0 14px;"><strong>{{ __('email.approved_online', [], $lang) }}</strong></p>
    @endif
    <p style="margin:0;">{{ __('email.reg_code', [], $lang) }}: <strong style="font-family:monospace;">{{ $registration->reg_code }}</strong></p>
@endsection
