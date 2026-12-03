@extends('emails.layout')

{{-- Dua bahasa dalam satu email: Indonesia, lalu Inggris --}}
@section('body')
    @php($time = $registration->checked_in_at?->format('H.i') ?? now()->format('H.i'))
    <p style="margin:0 0 14px;">{{ __('email.greeting', ['name' => $registration->full_name], 'id') }}</p>
    <p style="margin:0;">{{ __('email.onsite_body', ['time' => $time, 'category' => $registration->typeLabel('id')], 'id') }}</p>

    <hr style="margin:22px 0; border:0; border-top:1px solid #e2e8f0;">

    <p style="margin:0 0 14px; color:#475569;"><em>English</em></p>
    <p style="margin:0 0 14px;">{{ __('email.greeting', ['name' => $registration->full_name], 'en') }}</p>
    <p style="margin:0;">{{ __('email.onsite_body', ['time' => $time, 'category' => $registration->typeLabel('en')], 'en') }}</p>
@endsection
