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
                   class="{{ request()->routeIs('admin.roles.*') ? 'bg-red-600 text-white' : '' }} flex items-center px-3 py-2 text-sm rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                    <span>Roles</span>
                </a>
                <a href="{{ route('admin.permissions.index') }}"
                   class="flex items-center px-3 py-2 text-sm rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                    <span>Permissions</span>
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class=" flex items-center px-3 py-2 text-sm rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                    <span>Users</span>
                </a>
            </nav>
        </div>
    </x-slot>

    <!-- Main Content -->
    <x-slot name="slot">
        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-lg font-semibold text-gray-800">
                Edite The Role:
            </h1>
        </div>
        <div class="bg-white rounded-lg shadow p-6 mt-6">
            <form class="flex flex-row justify-start" method="POST" action="{{ route('admin.roles.update', ['role' => $role->id]) }}">
                @csrf
                @method('PUT')
                <div class="flex items-center border-b border-teal-500 py-2">

                    <input class="appearance-none bg-transparent border-none w-full text-gray-700 mr-3 py-1 px-2 leading-tight focus:outline-none"
                    type="text" placeholder="Role's Name..." name="name" id="nameInput"
                    value="{{ $role->name }}">

                    <button type="submit"
                    class="flex-shrink-0 bg-teal-500 hover:bg-teal-700 border-teal-500
                     hover:border-teal-700 text-sm border-4 text-white py-1 px-2 rounded"
                    >
                        send
                    </button>
                </div>
            </form>
        </div>


        <div class="bg-white rounded-lg shadow p-6 mt-5">
            <h1 class="text-lg font-semibold text-gray-800">
                Allowed Permissions are:
            </h1>
            <div class="border-b text-yellow-600 flex flex-row">
                @foreach ( $role->permissions as $permission)
                    <p>{{ $permission->name }} <span class="text-neutral-400 text-sm">||</span></p>
                @endforeach
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6 mt-5">
            <h1 class="text-lg font-semibold text-gray-800">
                Assign Permissions:
            </h1>
        </div>
        <div class="bg-white rounded-lg shadow p-6 mt-6">
            <form class="flex flex-row justify-start"
            method="POST"
            action="{{ route('admin.roles.permissions', ['role' => $role->id]) }}"
            >
                @csrf
                <div class="flex items-center border-b border-teal-500 py-2">

                    <label class="text-xl" style="max-width: 300px" for="">
                        <spam class="text-gray-700">Permissions</spam>
                        <select name="permissions[]" id="" class="appearance-none bg-transparent
                        border-none
                        w-full text-gray-700 mr-3 py-1 px-2 leading-tight
                        focus:outline-none"
                        multiple>
                        @foreach ($permissions as $permission )
                        <option
                        value="{{ $permission->id }}"
                        @selected($role->hasPermission($permission->name))>
                            {{ $permission->name }}
                        </option>
                        @endforeach
                        </select>
                    </label>

                    <button type="submit"
                    class="ms-3 flex-shrink-0 bg-teal-500 hover:bg-teal-700 border-teal-500
                     hover:border-teal-700 text-sm border-4 text-white py-1 px-2 rounded"
                    >
                        Assign
                    </button>
                </div>
            </form>
        </div>


        @error('name')
            <p>
               {{ $message}}
            </p>
        @enderror
        <div class="flex justify-end mt-2">
            <a href="{{ route('admin.roles.index') }}"
            class="text-white bg-indigo-400 hover:bg-slate-950 rounded p-2"
            >
                Back
            </a>
        </div>
    </x-slot>

</x-admin-layout>
