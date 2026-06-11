@component('mail::message')
# New Support Request

**Name:** {{ $payload['name'] }}

**Email:** {{ $payload['email'] }}

**Reason:** {{ $payload['reason'] }}

**Message:**

{{ $payload['message'] }}

Thanks,

{{ config('app.name') }}
@endcomponent
