<!-- Email template for Admin -->
<x-mail::message>
# Hello!

This is an email template for Admin module.

<x-mail::button :url="url('/')">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
