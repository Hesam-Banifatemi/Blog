<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Your Posts and Comments') }}
        </h2>
    </x-slot>

    @if (Session::has('message'))
        <div x-data="{ bannerOpen: true }" x-show="bannerOpen"
            class="relative isolate flex items-center gap-x-6 overflow-hidden bg-gray-50 px-6 py-2.5 sm:px-3.5 sm:before:flex-1">
            <div aria-hidden="true"
                class="absolute top-1/2 left-[max(-7rem,calc(50%-52rem))] -z-10 -translate-y-1/2 transform-gpu blur-2xl">
                <div style="clip-path: polygon(74.8% 41.9%, 97.2% 73.2%, 100% 34.9%, 92.5% 0.4%, 87.5% 0%, 75% 28.6%, 58.5% 54.6%, 50.1% 56.8%, 46.9% 44%, 48.3% 17.4%, 24.7% 53.9%, 0% 27.9%, 11.9% 74.2%, 24.9% 54.1%, 68.6% 100%, 74.8% 41.9%)"
                    class="aspect-577/310 w-144.25 bg-linear-to-r from-[#ff80b5] to-[#9089fc] opacity-30"></div>
            </div>
            <div aria-hidden="true"
                class="absolute top-1/2 left-[max(45rem,calc(50%+8rem))] -z-10 -translate-y-1/2 transform-gpu blur-2xl">
                <div style="clip-path: polygon(74.8% 41.9%, 97.2% 73.2%, 100% 34.9%, 92.5% 0.4%, 87.5% 0%, 75% 28.6%, 58.5% 54.6%, 50.1% 56.8%, 46.9% 44%, 48.3% 17.4%, 24.7% 53.9%, 0% 27.9%, 11.9% 74.2%, 24.9% 54.1%, 68.6% 100%, 74.8% 41.9%)"
                    class="aspect-577/310 w-144.25 bg-linear-to-r from-[#ff80b5] to-[#9089fc] opacity-30"></div>
            </div>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                <p class="text-sm/6 text-gray-900">
                    {{ Session::get('message') }}
                </p>

            </div>
            <div class="flex flex-1 justify-end">
                <button type="button" @click="bannerOpen = false" class="-m-3 p-3 focus-visible:-outline-offset-4">
                    <span class="sr-only">Dismiss</span>
                    <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true"
                        class="size-5 text-gray-900">
                        <path
                            d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                    </svg>
                </button>
            </div>
        </div>
    @endif

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if( Auth::user()->hasRole('admin') || Auth::user()->role->hasPermission('Create post'))
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg my-7">
                    <div class="p-6 text-gray-900">
                        <p>Your Posts:</p>
                        @forelse ($posts as $post)
                        <div class="bg-neutral-200 my-4 p-3 rounded-lg">
                            <h3 class="text-xl font-semibold">
                                {{ $post->title }}
                            </h3>
                            <p>{{ $post->body }}</p>
                        </div>
                        @empty
                            <p>You Have no Posts</p>
                        @endforelse
                        <button class="rounded-lg shadow bg-blue-800 p-1 w-[160px] my-1
                             text-white" type="button">
                                <a href="{{ route('posts.index') }}">
                                    Edit Your Posts
                                </a>
                        </button>
                    </div>
                </div>
            @endif
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg my-7">
                {{--
                 بر اساس نوشته هایی که طرف میسازه یعنی انگارده شده که پست های کاربر رو
                 ما داریم دریافت میکنیم.
                 --}}
                @forelse ( $comments as $comment )
                <div class="p-6 text-gray-900">

                    <p>Your Comment for
                        <span class="underline">
                            <a href="{{ route('BlogHome.posts.show', ['post' => $comment->post]) }}">{{ $comment->post->title }}</a>
                        </span> :
                    </p>
                        <p class="bg-red-100 overflow-hidden shadow-sm sm:rounded-lg my-4 p-3">
                            {{ $comment->comment_body }}
                        </p>
                        <button class="rounded-lg shadow bg-blue-800 p-1 w-[160px] my-1
                         text-white" type="button">
                            <a href="{{ route('yourComments.edit', ['comment' => $comment]) }}">
                                Edit
                            </a>
                        </button>
                        <form
                            action="{{ route('yourComments.destroy', [ 'comment' => $comment]) }}"
                            method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-lg shadow bg-red-600 p-1 w-[160px] my-1 text-white" type="submit"
                                onclick="confirm('To Delete The Comment Please Confirm!')">
                                Delete
                            </button>
                        </form>
                    <br>
                </div>
                @empty
                    <p>Your Have No Comments</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
