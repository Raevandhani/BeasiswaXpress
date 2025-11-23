@extends('layout.app')

@section('title', 'Home')

@section('content')
    <div class="flex items-center justify-between mt-24">
        <div class="space-y-6 w-1/2">
            <h1 class="text-6xl">Your scholarship journey starts here!</h1>
            <h4 class="text-justify">
                Explore a variety of scholarship programs for students across Indonesia, from academic to achievement-based opportunities, and find the ones that best suit your educational needs.
            </h4>
            <div class="space-x-3">
                <a href="{{ route('beasiswa.index') }}">
                    <button class="bg-teal-600 hover:bg-teal-700 text-white font-bold px-8 py-3 rounded-lg transition-all hover:cursor-pointer">
                        Get Started
                    </button>
                </a>
                <a href="{{ route('apply.create') }}">
                    <button class="relative font-bold px-8 py-3 transition-all hover:cursor-pointer
                        before:content-['']
                        before:absolute
                        before:bottom-2
                        hover:before:bottom-1
                        before:left-1/2
                        before:-translate-x-1/2
                        before:h-1
                        before:w-2/3
                        before:bg-teal-600
                        before:rounded-full
                        before:transition-all
                        before:duration-300">
                        Apply Now
                    </button>
                </a>
            </div>
        </div>
    
        <div class="">
            <img src="{{ asset('images/holding-book.png') }}" alt="holding-book">
        </div>
    </div>
@endsection