@component('mail::message')
# Support Request Update

Hello {{ $ticket->name }},

We have replied to your support request (Ticket #{{ $ticket->id }}):

---

{{ $response }}

---

Your original message:

> {{ $ticket->message }}

Thanks,

{{ config('app.name') }} Support Team
@endcomponent
