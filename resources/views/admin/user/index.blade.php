@extends('layout.admin')

@section('content')

<div class="p-6">

    {{-- ===================== --}}
    {{-- Page Title --}}
    {{-- ===================== --}}
    <h1 class="text-3xl font-bold mb-4">Người dùng</h1>

    {{-- ===================== --}}
    {{-- Search and Create --}}
    {{-- ===================== --}}
    <div class="flex justify-between items-center mb-4">

        {{-- Search form --}}
        <form class="flex items-center space-x-2" method="GET">

            <input
                type="text"
                name="keyword"
                placeholder="Search by name..."
                value="{{ request('keyword') }}"
                class="border border-gray-300 rounded-lg px-4 py-2 w-64 focus:ring focus:ring-blue-200"
            >

            {{-- Blade button component --}}
            <x-button class="bg-blue-600 hover:bg-blue-700">
                Search
            </x-button>

        </form>

        {{-- Create new user --}}
        <a href="{{ route('admin.users.create') }}">
            <x-button class="bg-green-600 hover:bg-green-700">
                + Add User
            </x-button>
        </a>
    </div>

    {{-- ===================== --}}
    {{-- Display search keyword --}}
    {{-- ===================== --}}
    @if (request('keyword'))
        <p class="text-sm text-gray-500 mb-3">
            Search results for:
            <strong>"{{ request('keyword') }}"</strong>
        </p>
    @endif

    {{-- ===================== --}}
    {{-- Users Table --}}
    {{-- ===================== --}}
    <div class="bg-white shadow-md rounded-lg overflow-hidden">

        <table class="w-full text-left">

            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3 w-32">

                        {{-- Role filter --}}
                        <form method="GET" id="role-filter-form">
                            <select
                                name="role"
                                class="border border-gray-300 rounded-lg px-2 py-1 text-sm"
                                onchange="document.getElementById('role-filter-form').submit()"
                            >
                                <option value="">Role</option>

                                @foreach ($roles as $roleOption)
                                    <option
                                        value="{{ $roleOption }}"
                                        {{ $selectedRole == $roleOption ? 'selected' : '' }}
                                    >
                                        {{ ucfirst($roleOption) }}
                                    </option>
                                @endforeach
                            </select>

                            {{-- Preserve keyword when filtering --}}
                            <input type="hidden" name="keyword" value="{{ request('keyword') }}">
                        </form>

                    </th>
                    <th class="px-4 py-3 w-48">Created At</th>
                    <th class="px-4 py-3 text-center w-28">Actions</th>
                </tr>
            </thead>

            <tbody>

                {{-- @forelse handles both loop and empty state --}}
                @forelse ($users as $user)

                    <tr class="border-b hover:bg-gray-50 transition">

                        <td class="px-4 py-3 font-medium">
                            {{ $user->name }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $user->email }}
                        </td>

                        <td class="px-4 py-3">
                            {{-- Include role badge partial --}}
                            @include('admin.user.partials.role-badge', [
                                'role' => $user->role
                            ])
                        </td>

                        <td class="px-4 py-3">
                            {{ $user->created_at
                                ? $user->created_at->format('d/m/Y H:i')
                                : '-' }}
                        </td>

                        <td class="px-4 py-3 text-center">

                            <div class="flex justify-center space-x-2">

                                {{-- Edit action --}}
                                <a href="{{ route('admin.users.edit', $user->id) }}">
                                    <x-button class="bg-yellow-400 hover:bg-yellow-500 text-sm">
                                        Edit
                                    </x-button>
                                </a>

                                {{-- Delete action --}}
                                <form
                                    action="{{ route('admin.users.destroy', $user->id) }}"
                                    method="POST"
                                    data-confirm="Delete this user?"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <x-button class="bg-red-500 hover:bg-red-600 text-sm">
                                        Delete
                                    </x-button>
                                </form>

                            </div>

                        </td>

                    </tr>

                @empty
                    {{-- Reusable empty state --}}
                    @include('components.empty-state', [
                        'colspan' => 5,
                        'message' => 'No users found.'
                    ])
                @endforelse

            </tbody>

        </table>

    </div>

    {{-- ===================== --}}
    {{-- Pagination --}}
    {{-- ===================== --}}
    <div class="mt-4 flex justify-center">
        {{ $users->links('vendor.pagination.numbers') }}
    </div>

</div>

@endsection
