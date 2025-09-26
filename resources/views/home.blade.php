@extends('layouts.app')

@section('content')
<div class="text-center mt-10 max-w-4xl mx-auto px-4">
    <h1 class="text-4xl md:text-5xl font-bold mb-4" data-translate="homeTitle">Welcome to the App</h1>
    <p class="text-lg md:text-xl mb-6" data-translate="homeDesc">
        This app allows you to manage users easily, with a clean and responsive interface.
    </p>
    {{-- Removed JS listener, using standard anchor for cleaner code --}}
    <a href="/users" id="get-started" class="px-6 py-3 bg-blue-500 dark:bg-blue-700 text-white rounded hover:bg-blue-600 dark:hover:bg-blue-800 inline-block md:text-lg" data-translate="getStarted">
        Get Started
    </a>
</div>
@endsection
