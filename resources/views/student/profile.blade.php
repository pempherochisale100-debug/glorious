@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <h1 class="text-2xl font-semibold text-gray-800">My Profile</h1>
    <a href="{{ route('student.dashboard') }}" class="text-gray-600 hover:underline">← Back to Home</a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- LEFT: Photo + quick summary --}}
    <div class="bg-white rounded border border-gray-200 shadow-sm p-6 flex flex-col items-center text-center">
        @if($student->photo_path)
            <img src="{{ asset('storage/' . $student->photo_path) }}"
                 alt="{{ $student->user->name ?? 'Student' }}"
                 class="w-32 h-32 rounded-full object-cover border-4 border-teal-500 mb-4">
        @else
            <div class="w-32 h-32 rounded-full bg-gray-200 border-4 border-teal-500 flex items-center justify-center text-4xl font-bold text-gray-500 mb-4">
                {{ strtoupper(substr($student->user->name ?? 'S', 0, 1)) }}
            </div>
        @endif

        <h2 class="text-lg font-bold text-gray-800">{{ $student->user->name ?? 'N/A' }}</h2>
        <p class="text-sm text-gray-500">{{ $student->admission_number }}</p>
        <p class="text-sm text-gray-500 mt-1">{{ $student->classroom->name ?? 'N/A' }}</p>
    </div>

    {{-- RIGHT: Details + credentials --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Read-only student record --}}
        <div class="bg-white rounded border border-gray-200 shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Student Details</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Full Name</p>
                    <p class="font-semibold">{{ $student->user->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Registration / Admission Number</p>
                    <p class="font-semibold">{{ $student->admission_number }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Gender</p>
                    <p class="font-semibold">{{ $student->gender ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Date of Birth</p>
                    <p class="font-semibold">
                        {{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y') : 'N/A' }}
                    </p>
                </div>
                <div>
                    <p class="text-gray-500">Age</p>
                    <p class="font-semibold">
                        {{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->age . ' years' : 'N/A' }}
                    </p>
                </div>
                <div>
                    <p class="text-gray-500">Class</p>
                    <p class="font-semibold">{{ $student->classroom->name ?? 'N/A' }}</p>
                </div>
            </div>

            <div class="mt-6">
                <p class="text-gray-500 text-sm mb-2">Subjects Taken</p>
                @if($student->subjects && $student->subjects->count())
                    <div class="flex flex-wrap gap-2">
                        @foreach($student->subjects as $subject)
                            <span class="px-3 py-1 bg-teal-50 text-teal-800 border border-teal-200 rounded text-xs font-medium">
                                {{ $subject->name }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-400 text-sm">No subjects registered yet.</p>
                @endif
                <div>
                    <p class="text-gray-500">Parent / Guardian Name</p>
                    <p class="font-semibold">{{ $student->guardian_name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Guardian Contact</p>
                    <p class="font-semibold">{{ $student->guardian_phone ?? 'N/A' }} ({{ $student->guardian_relationship ?? 'Guardian' }})</p>
                </div>
            </div>

            <p class="text-xs text-gray-400 mt-6">
                These details are maintained by the school administration. Contact your class teacher if something needs correction.
            </p>
        </div>

        {{-- Editable login credentials --}}
        <div class="bg-white rounded border border-gray-200 shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-1">Login Credentials</h3>
            <p class="text-xs text-gray-500 mb-4">You may change your display name, email, and password here.</p>

            @if($errors->any())
                <div class="bg-red-100 text-red-800 p-3 rounded mb-4 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('student.credentials.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Display Name / Username</label>
                    <input type="text" name="name" value="{{ old('name', $student->user->name) }}"
                           class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $student->user->email) }}"
                           class="w-full border rounded px-3 py-2" required>
                </div>

                <hr class="my-4">

                <p class="text-sm font-semibold text-gray-700">Change Password (leave blank to keep current)</p>

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Current Password</label>
                    <input type="password" name="current_password" class="w-full border rounded px-3 py-2">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">New Password</label>
                        <input type="password" name="password" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2">
                    </div>
                </div>

                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Save Credentials
                </button>
            </form>
        </div>

    </div>
</div>
@endsection