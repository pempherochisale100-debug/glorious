@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Update Profile Information --}}
    <div class="bg-white shadow-sm sm:rounded-lg p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Profile Information</h2>
        @include('profile.partials.update-profile-information-form')
    </div>

    {{-- Update Password --}}
    <div class="bg-white shadow-sm sm:rounded-lg p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Update Password</h2>
        @include('profile.partials.update-password-form')
    </div>

    {{-- Delete Account --}}
    <div class="bg-white shadow-sm sm:rounded-lg p-6">
        <h2 class="text-lg font-semibold text-red-600 mb-4">Delete Account</h2>
        @include('profile.partials.delete-user-form')
    </div>

</div>
@endsection