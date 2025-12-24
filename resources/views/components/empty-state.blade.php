{{--
    Component: Empty State
    Purpose:
    - Reusable UI when no data is available
    - Used in tables or lists
--}}

<tr>
    <td colspan="{{ $colspan ?? 1 }}" class="text-center py-6 text-gray-500">
        {{ $message ?? 'No data found.' }}
    </td>
</tr>
