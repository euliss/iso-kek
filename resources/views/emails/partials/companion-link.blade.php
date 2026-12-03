{{-- Tombol pendaftaran pendamping/ajudan VIP (maks. 1 orang) yang langsung terhubung dengan tamu --}}
@if($invitation->acceptsCompanion() && $invitation->attendance_mode !== 'daring' && ! $invitation->companion()->exists())
    <div style="margin:18px 0 0; padding:14px 16px; border:1px solid #fcd34d; background:#fffbeb; border-radius:10px;">
        <p style="margin:0; color:#78350f;">{{ __('rsvp.companion_link_note', ['name' => $invitation->attendeeLabel($lang)], $lang) }}</p>
        <p style="margin:12px 0 0;">
            <a href="{{ $invitation->companionRegistrationUrl($lang) }}" style="display:inline-block; padding:10px 18px; background:#16256f; color:#ffffff; text-decoration:none; font-weight:700; border-radius:8px;">{{ __('rsvp.companion_link_button', [], $lang) }}</a>
        </p>
    </div>
@endif
