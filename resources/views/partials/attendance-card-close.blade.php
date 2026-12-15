@php
    $cardUrl = $cardLinks[$card.':'.$value] ?? null;
@endphp
@if($cardLinks === null)
</button>
@elseif($cardUrl)
</a>
@else
</div>
@endif
