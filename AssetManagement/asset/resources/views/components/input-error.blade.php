{{-- resources/views/components/input-error.blade.php --}}
@props(['messages' => []]) {{-- Changed: Added a default empty array for messages --}}

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'text-sm text-red-600 space-y-1']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif