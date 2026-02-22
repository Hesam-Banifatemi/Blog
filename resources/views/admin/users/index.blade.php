<x-admin-layout>

    <!-- Header -->
    {{-- <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            {{ __(' ') }}
        </h2>
    </x-slot> --}}

    <!-- Sidebar -->
    <x-slot name="sidebar">
        <div class="p-6">
            <div class="mb-6 border-b pb-4">
                <h3 class="text-lg font-bold text-gray-700">
                    THE PANEL
                </h3>
            </div>

            <nav class="space-y-2">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">
                    Navigation
                </p>

                <a href="{{ route('dashboard') }}"
                   class="flex items-center px-3 py-2 text-sm rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.roles.index') }}"
                   class="flex items-center px-3 py-2 text-sm rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                    <span>Roles</span>
                </a>
                <a href="{{ route('admin.permissions.index') }}"
                   class="flex items-center px-3 py-2 text-sm rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                    <span>Permissions</span>
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="{{ request()->routeIs('admin.users.*') ? 'bg-red-600 text-white' : '' }} flex items-center px-3 py-2 text-sm rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                    <span>Users</span>
                </a>
            </nav>
        </div>
    </x-slot>

    <!-- Main Content -->
    <x-slot name="slot">
        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-lg font-semibold text-gray-800">
                Users:
            </h1>
        </div>

        <div class="bg-white rounded-lg shadow p-6 mt-3">
            <table class="w-full table-auto">
                <thead>
                    <tr>
                        <th class="text-red-600 text-xl p-4 text-start">ID</th>
                        <th class="text-red-600 text-xl p-4 text-start">Name</th>
                        <th class="text-red-600 text-xl p-4 text-start">E/D</th>
                        <th class="text-red-600 text-xl  text-start">Role</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                    <tr>
                        <td class="p-4">{{ $user->id }}</td>
                        <td class="p-4">{{ $user->name }}</td>
                        @if ($user->role->name == 'admin' && $user->id == 1)
                        <td class="p-4" >
                            <p>
                                Uneditable
                            </p>
                        </td>
                        @endif
                        @if ($user->role->name !== 'admin')
                        <td class="p-4 text-blue-500" >
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.users.edit', ['user' => $user->id]) }}">
                                    Edit
                                </a>
                                <form method="POST"
                                action="{{ route('admin.users.destroy', ['user' => $user->id]) }}"
                                onsubmit="return confirm('Are You Sure?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hove:underline" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                        @endif
                        @if ($user->role->name == 'admin' && $user->id != 1)
                            <td class="p-4 text-blue-500" >
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.users.edit', ['user' => $user->id]) }}">
                                    Edit
                                </a>
                                <form method="POST"
                                action="{{ route('admin.users.destroy', ['user' => $user->id]) }}"
                                onsubmit="return confirm('Are You Sure?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hove:underline" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                        @endif
                        <td class="">
                            {{ $user->role->name }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="p-4 "></td>
                        <td class="p-4 "></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-slot>

</x-admin-layout>
