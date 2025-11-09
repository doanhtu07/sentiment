@props(['messages'])

@if ($messages)
    <div role="alert" {{ $attributes->class(['invalid-feedback', 'mt-2']) }}>
        @foreach ((array) $messages as $message)
            <div>
                {{ $message }}
            </div>
        @endforeach
    </div>
@endif
