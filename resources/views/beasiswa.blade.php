@extends('layout.app')

@section('title', 'Beasiswa')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 {{ $beasiswas->isEmpty() ? 'pt-64' : 'mt-16 mb-20' }}">
        @forelse ($beasiswas as $data)
            <div class="bg-white border border-teal-700/50 rounded-xl p-6 shadow-sm w-full">
                <h2 class="text-xl font-semibold text-gray-900">{{ $data->name }}</h2>
                <p class="text-sm text-gray-500 mt-1">Lorem Ipsum</p>
                <p class="text-gray-600 text-sm leading-relaxed mt-4 text-justify">
                    {{ $data->desc }}
                </p>
            
                <div class="flex items-center gap-4 mt-6">
                    <a href="{{ route('apply.create') }}">
                        <button
                            class="px-8 py-2 bg-teal-600 text-white text-sm font-medium rounded-md hover:bg-teal-700 hover:cursor-pointer transition w-fit whitespace-nowrap inline-flex">
                            Apply Now
                        </button>
                    </a>
                    <form action="{{ route('beasiswa.destroy', $data->id) }}" method="POST" class="w-full">
                        @csrf
                        @method('DELETE')
                        <button
                            class="text-sm text-teal-600 hover:text-teal-700 font-medium underline underline-offset-2 hover:cursor-pointer transition">
                            Delete Beasiswa
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center col-span-full">
                <h1 class="text-5xl mb-2 text-gray-600/80 font-bold">No Result Found</h1>
                <div class="text-gray-400">
                    <h4>We couldn't find any available Beasiswa</h4>
                    <h4>Try again next time</h4>
                    <h4 class="py-5">Or</h4>
                </div>
            </div>
        @endforelse
    </div>

    <div class="w-full text-center">
        <button id="toggle"
            class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition hover:cursor-pointer">
            Create Beasiswa
        </button>
    </div>

    <form id="create" action="{{ route('beasiswa.store') }}" method="POST" enctype="multipart/form-data"
        class="hidden bg-white rounded-xl p-10 shadow-md space-y-7 border border-gray-200 mt-6">
        @csrf

        <h2 class="text-2xl font-semibold text-gray-800">Create New Beasiswa</h2>

        <div class="flex flex-col">
            <label for="name" class="text-sm font-medium text-gray-700 mb-1">Title</label>
            <input type="text" name="name" id="name"
                class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-gray-50 focus:ring-2 focus:ring-teal-500 focus:bg-white transition"
                required>
        </div>

        <div class="flex flex-col">
            <label for="desc" class="text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="desc" id="desc" rows="4"
                class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-gray-50 focus:ring-2 focus:ring-teal-500 focus:bg-white transition resize-none"
                required></textarea>
        </div>

        <div class="flex justify-center items-center mt-4">
            <button type="submit"
                class="px-32 py-3 bg-teal-600 hover:bg-teal-700 text-white font-medium rounded-lg shadow transition hover:cursor-pointer">
                Create Data
            </button>
        </div>
    </form>

    <script>
        const toggleBtn = document.getElementById('toggle');
        const form = document.getElementById('create');

        toggleBtn.addEventListener('click', () => {
            form.classList.toggle('hidden');

            toggleBtn.textContent = form.classList.contains('hidden')
                ? "Create Beasiswa"
                : "Hide Form";
        });
    </script>
@endsection