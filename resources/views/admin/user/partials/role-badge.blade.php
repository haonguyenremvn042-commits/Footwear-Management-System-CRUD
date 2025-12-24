{{--
    Partial View: Role Badge
    Purpose:
    - Display user role with different colors
    - Keep role-related UI logic in one place
--}}

@php
    $color = match($role) {
        'admin' => 'bg-red-500',
        'staff' => 'bg-yellow-500',
        default => 'bg-gray-500'
    };
@endphp

<span class="px-2 py-1 text-white rounded text-sm {{ $color }}">
    {{ ucfirst($role) }}
</span>
