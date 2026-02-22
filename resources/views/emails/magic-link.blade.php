<x-mail::message>
# Hello {{ $name }},

Click the button below to sign in to your account. This link will expire in 15 minutes.

<x-mail::button :url="$url">
Sign In
</x-mail::button>

If you didn't request this email, you can safely ignore it.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
