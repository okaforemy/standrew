<x-mail::message>
# New Contact Form Submission

You have received a new message from the St Andrew Catholic Church website contact form.

**From:** {{ $contactData['name'] }}  
**Email:** {{ $contactData['email'] }}  
@if(isset($contactData['subject']) && $contactData['subject'])
**Subject:** {{ $contactData['subject'] }}
@endif

## Message:

{{ $contactData['message'] }}

---

This message was sent from the contact form at {{ config('app.url') }}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
