{{--
    Blade Component: Button
    Purpose:
    - Reusable button component
    - Avoid duplicated CSS classes
    - Make UI consistent across the project
--}}
<button {{ $attributes->merge([
    'class' => 'px-4 py-2 rounded-lg text-white transition'
]) }}>
    {{ $slot }}
</button>
