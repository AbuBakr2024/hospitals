<x-mail::message>
{{$name}}
تم حجز موعك بتاريخ : {{$appointment}}
<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
