@props(['sentiment'])

@if ($sentiment > 4)
    <span class="badge fw-normal fs-6 bg-success-subtle text-success-emphasis">
        Sentiment: <strong>{{ $sentiment }}</strong>
    </span>
@elseif ($sentiment > -4)
    <span class="badge fw-normal fs-6 bg-primary-subtle text-primary-emphasis">
        Sentiment: <strong>{{ $sentiment }}</strong>
    </span>
@else
    <span class="badge fw-normal fs-6 bg-danger-subtle text-danger-emphasis">
        Sentiment: <strong>{{ $sentiment }}</strong>
    </span>
@endif