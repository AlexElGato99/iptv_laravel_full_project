@php
    $ads = \App\Models\Advertisement::getByPlacement($placement ?? 'home');
@endphp
@if($ads->count() > 0)
    @foreach($ads as $ad)
        <div class="my-8 text-center">
            {!! html_entity_decode($ad->body) !!}
        </div>
    @endforeach
@endif
