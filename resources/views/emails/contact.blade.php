<x-mail::message>
# {{__('New Contact Form Submission')}}

{{__('You have received a new message from your website contact form.')}}

---

**{{__('Name')}}:** {{$content['name']}}

**{{__('Email')}}:** {{$content['email']}}

**{{__('Subject')}}:** {{$content['subject']}}

---

### {{__('Message')}}

{{$content['message']}}

---

{{__('You can reply directly to this email to respond to')}} {{$content['name']}}.

{{__('Thanks')}},<br>
{{ config('app.name') }}
</x-mail::message>
