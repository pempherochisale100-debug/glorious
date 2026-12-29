@extends('layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')
<div class="p-6">

    {{-- Welcome banner with glowing profile picture --}}
    <div class="bg-white rounded-lg shadow p-6 mb-6 flex items-center gap-6">

        {{-- Glowing circular profile picture --}}
        <div class="relative shrink-0">
            {{-- Outer glow ring --}}
            <div class="absolute inset-0 rounded-full bg-gradient-to-tr from-blue-500 via-purple-500 to-pink-500 blur-md opacity-70 animate-pulse"></div>

            {{-- Crisp gradient border --}}
            <div class="relative p-1 rounded-full bg-gradient-to-tr from-blue-500 via-purple-500 to-pink-500">
                @if(Auth::user()->profile_photo_path)
                    <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}"
                         alt="{{ Auth::user()->name }}"
                         class="w-24 h-24 rounded-full object-cover border-4 border-white">
                @else
                    {{-- Fallback: initials inside the circle --}}
                    <div class="w-24 h-24 rounded-full bg-gray-200 border-4 border-white flex items-center justify-center text-2xl font-bold text-gray-600">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                @endif
            </div>
        </div>

        <div>
            <h2 class="text-xl font-bold">Welcome, {{ Auth::user()->name }}</h2>
            <p class="text-gray-600 mt-1">
                Department: {{ Auth::user()->department ?? 'N/A' }}
            </p>
        </div>
    </div>

    {{-- Module cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <a href="{{ route('teacher.profile') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
            <span class="nav-icon mr-3">👤</span>
            <span class="nav-text">My Profile</span>
        </a>

        <a href="{{ route('grades.create') }}"
           class="bg-white rounded-lg shadow p-6 hover:shadow-lg hover:-translate-y-1 transition transform block">
            <div class="flex items-center justify-between mb-4">
                <span class="text-3xl">📝</span>
                <span class="text-xs uppercase tracking-wide text-blue-600 font-semibold">Marks</span>
            </div>
            <h3 class="text-lg font-bold text-gray-800">Capture Marks</h3>
            <p class="text-sm text-gray-500 mt-1">Enter student scores for an exam.</p>
        </a>

        <a href="{{ route('teacher.results') }}"
           class="bg-white rounded-lg shadow p-6 hover:shadow-lg hover:-translate-y-1 transition transform block">
            <div class="flex items-center justify-between mb-4">
                <span class="text-3xl">📊</span>
                <span class="text-xs uppercase tracking-wide text-green-600 font-semibold">Results</span>
            </div>
            <h3 class="text-lg font-bold text-gray-800">Class Results</h3>
            <p class="text-sm text-gray-500 mt-1">View performance and submit to HoD.</p>
        </a>

        <a href="{{ route('teacher.students') }}"
           class="bg-white rounded-lg shadow p-6 hover:shadow-lg hover:-translate-y-1 transition transform block">
            <div class="flex items-center justify-between mb-4">
                <span class="text-3xl">👤</span>
                <span class="text-xs uppercase tracking-wide text-purple-600 font-semibold">Directory</span>
            </div>
            <h3 class="text-lg font-bold text-gray-800">My Students</h3>
            <p class="text-sm text-gray-500 mt-1">Browse students in your classes.</p>
        </a>

        <a href="{{ route('teacher.review') }}"
           class="bg-white rounded-lg shadow p-6 hover:shadow-lg hover:-translate-y-1 transition transform block">
            <div class="flex items-center justify-between mb-4">
                <span class="text-3xl">✅</span>
                <span class="text-xs uppercase tracking-wide text-amber-600 font-semibold">Review</span>
            </div>
            <h3 class="text-lg font-bold text-gray-800">Review &amp; Submit Marks</h3>
            <p class="text-sm text-gray-500 mt-1">Check captured marks and send to HoD.</p>
        </a>

    </div>
</div>
@endsection