<x-guest-layout>



    <x-slot name='slot'>
        <div class="justify-items-center flex-1 flex-col relative">
            @can('create', App\Models\Post::class)
                <a class="rounded-lg shadow bg-amber-200 p-4 fixed"
                href="{{ route('posts.create') }}">
                    Create a Post
                </a>
            @endcan
            <a class="rounded-lg shadow bg-amber-200 ms-[900px] p-4 fixed"
                href="{{ route('dashboard') }}">
                    Back To Dashboard
            </a>
            <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-lg font-semibold text-gray-800">
                Posts:
            </h1>
            </div>
            <div class="w-3/4 bg-black/10 rounded-lg shadow p-6 mt-3">
                <table class="w-full table-auto">
                    <thead>
                        <tr>
                            <th class="text-red-600 text-xl p-4 text-start">ID</th>
                            <th class="text-red-600 text-xl p-4 text-start">Title</th>
                            <th class="text-red-600 text-xl p-4 text-start">E/D</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($posts as $post)
                        <tr>
                            <td class="p-4">{{ $post->id }}</td>
                            <td class="p-4">{{ $post->title }}</td>

                            <td class="p-4 text-blue-500" >
                                <div class="flex space-x-2">
                                    @can('update', $post)
                                    <a href="{{ route('posts.edit', ['post' => $post->id]) }}">
                                        Edit
                                    </a>
                                    @endcan
                                    @can('delete', $post)
                                    <form method="POST"
                                    action="{{ route('posts.destroy', ['post' => $post->id]) }}"
                                    onsubmit="return confirm('Are You Sure?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hove:underline" type="submit">
                                            Delete
                                        </button>
                                    </form>
                                    @endcan
                                </div>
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
                {{ $posts->links() }}
            </div>
        </div>
    </x-slot>

</x-guest-layout>
