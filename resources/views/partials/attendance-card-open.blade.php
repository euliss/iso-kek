@php
    $cardKey = $card.':'.$value;
    $cardUrl = $cardLinks[$cardKey] ?? null;
@endphp
@if($cardLinks === null)
<button type="button" data-card="{{ $card }}" data-card-value="{{ $value }}" aria-pressed="false" class="{{ $cardBase }} {{ $classes }}">
@elseif($cardUrl)
<a href="{{ $cardUrl }}" @if(in_array($cardKey, $activeCards, true)) aria-current="true" @endif class="{{ $cardBase }} {{ $classes }}">
@else
<div class="{{ str_replace('hover:border-[#16256F]', '', $cardBase) }} {{ $classes }}">
@endif
