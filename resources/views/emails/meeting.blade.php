@component('mail::message')
# {{ $data['title'] }}


The body of your message.

@component('mail::button', ['url' => $data['join_url']])
Zoom Link
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent

