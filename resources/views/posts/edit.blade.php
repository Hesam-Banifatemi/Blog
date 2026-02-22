<x-guest-layout>
    {{--  --}}
    <x-slot name='slot'>
        @if( Session::has('message'))
        <div x-data="{ bannerOpen: true }" x-show="bannerOpen" class="relative isolate flex items-center gap-x-6 overflow-hidden bg-gray-50 px-6 py-2.5 sm:px-3.5 sm:before:flex-1">
            <div aria-hidden="true" class="absolute top-1/2 left-[max(-7rem,calc(50%-52rem))] -z-10 -translate-y-1/2 transform-gpu blur-2xl">
                <div style="clip-path: polygon(74.8% 41.9%, 97.2% 73.2%, 100% 34.9%, 92.5% 0.4%, 87.5% 0%, 75% 28.6%, 58.5% 54.6%, 50.1% 56.8%, 46.9% 44%, 48.3% 17.4%, 24.7% 53.9%, 0% 27.9%, 11.9% 74.2%, 24.9% 54.1%, 68.6% 100%, 74.8% 41.9%)" class="aspect-577/310 w-144.25 bg-linear-to-r from-[#ff80b5] to-[#9089fc] opacity-30"></div>
            </div>
            <div aria-hidden="true" class="absolute top-1/2 left-[max(45rem,calc(50%+8rem))] -z-10 -translate-y-1/2 transform-gpu blur-2xl">
                <div style="clip-path: polygon(74.8% 41.9%, 97.2% 73.2%, 100% 34.9%, 92.5% 0.4%, 87.5% 0%, 75% 28.6%, 58.5% 54.6%, 50.1% 56.8%, 46.9% 44%, 48.3% 17.4%, 24.7% 53.9%, 0% 27.9%, 11.9% 74.2%, 24.9% 54.1%, 68.6% 100%, 74.8% 41.9%)" class="aspect-577/310 w-144.25 bg-linear-to-r from-[#ff80b5] to-[#9089fc] opacity-30"></div>
            </div>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                <p class="text-sm/6 text-gray-900">
                {{ Session::get('message') }}
                </p>

            </div>
            <div class="flex flex-1 justify-end">
                <button type="button" @click="bannerOpen = false"
                 class="-m-3 p-3 focus-visible:-outline-offset-4">
                <span class="sr-only">Dismiss</span>
                <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="size-5 text-gray-900">
                    <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                </svg>
                </button>
            </div>
        </div>
        @endif

        <div class="bg-emerald-200 rounded-lg shadow p-6 mt-6">
            <h2 class="mb-3">Update The Post:</h2>
            <form action="{{ route('posts.update', ['post' => $post]) }}"
            method="POST" enctype="multipart/form-data">
            @csrf
            @method("PUT")
                <input class="pb-4 pt-4 mb-3 appearance-none bg-white border-[#e3e3e0] w-full text-gray-700 mr-3 py-1 px-2 leading-tight focus:outline-none"
                type="text" placeholder="Post's Title..." name="title" id="title"
                value="{{ $post->title }}">
                @error('title')
                <p class="mt-4 mb-3 text-red-600">
                    {{ $message}}
                </p>
                @enderror
                <label class="mt-[20px] appearance-none bg-white border-[#e3e3e0] w-full text-gray-700 mr-3
                py-1 px-2 leading-tight focus:outline-none"
                for="body"
                >
                    Post Body:
                </label>
                <textarea class="h-[200px] mt-3 pb-4 pt-4 appearance-none bg-white border-[#e3e3e0] w-full text-gray-700 mr-3 py-1 px-2 leading-tight focus:outline-none"
                type="text" placeholder="Post's Body..." name="body"
                id="body" value=""
                >
                    {{ $post->body }}
                </textarea>
                @error('body')
                <p class="mt-4 mb-3 text-red-600">
                {{ $message}}
                </p>
                @enderror
                @if( $post->image)
                    <div>
                        <p>the former image is:</p>
                        <img class="my-3 w-[80px]" src="{{ asset('storage/'.$post?->image) }}" alt="post_image">
                    </div>
                @endif
                <input  type="file" name="image" id="image">{{-- -?? --}}
                @error('image')
                    {{ $message }}
                @enderror
                <button type="submit"
                class="flex-shrink-0 mt-6 bg-teal-500 hover:bg-teal-700 border-teal-500
                hover:border-teal-700 ms-4 text-sm border-4 text-white py-1 px-2 rounded"
                >
                    Update
                </button>
            </form>
        </div>
        <button type='button'
            class="flex-shrink-0 mt-6 bg-teal-500 hover:bg-teal-700 border-teal-500
            hover:border-teal-700 ms-4 text-sm border-4 text-white py-1 px-2 rounded"
            >
            <a class="decoration-none text-black" href="{{ route('posts.index') }}">
                Back To Posts
            </a>
        </button>
    </x-slot>
</x-guest-layout>
