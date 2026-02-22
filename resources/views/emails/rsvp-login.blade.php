<x-mail::message>
# Hello {{ $name }},

Click the button below to update your RSVP for **{{ $eventTitle }}**. This link will expire in 30 minutes.

<x-mail::button :url="$url">
Update Your RSVP
</x-mail::button>

If you didn't request this email, you can safely ignore it.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
