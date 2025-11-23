<nav class="flex items-center justify-between mt-4 mx-8">
    <a href="{{ url('/') }}">
        <h1 class="text-2xl font-bold">Beasiswa<span class="text-teal-600">Xpress</span></h1>
    </a>

    <div class="flex items-center gap-7 text-md">
        <x-nav-link 
            href="/" 
            activeHref="/"
        >
            Home
        </x-nav-link>

        <x-nav-link 
            href="{{ route('beasiswa.index') }}" 
            activeHref="beasiswa.index"
        >
            Beasiswa
        </x-nav-link>
        
        <x-nav-link 
            href="{{ route('apply.index') }}" 
            activeHref="apply.index"
        >
            Results
        </x-nav-link>
        
        <a href="{{ route('apply.create') }}" class="ml-1">
            <button class="bg-teal-600 hover:bg-teal-700 text-white font-bold px-8 py-2 rounded-lg transition-all hover:cursor-pointer">
                Apply Now
            </button>
        </a>
    </div>
</nav>