@extends('emails.layout')

@section('body')
    <p style="margin:0 0 14px;">{{ __('email.greeting', ['name' => $registration->full_name], $lang) }}</p>
    <p style="margin:0 0 14px;">{{ __('email.duplicate_body.' . ($registration->status === 'confirmed' ? 'approved' : $registration->status), [], $lang) }}</p>
    <p style="margin:0; color:#64748b; font-size:13px;">{{ __('email.duplicate_ignore', [], $lang) }}</p>
@endsection
