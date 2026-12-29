@extends('layouts.app')

@section('title', 'Admin Help & Guide')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-semibold text-gray-800">Admin Help &amp; Guide</h1>
    <p class="text-gray-500 text-sm">How to manage Glorious School MIS as Head Teacher / Deputy / HoD / Senate.</p>
</div>

<div class="space-y-4">
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">🏠 Admin Dashboard</h2>
        <p class="text-sm text-gray-600">Overview of total students, teachers, classes, subjects, and pending/submitted grades.</p>
    </div>
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">🎓 Manage Students</h2>
        <p class="text-sm text-gray-600">Select a class to view students. Use "+ Register New Student" to add students, upload photos, capture guardian contacts, fee balance, and assign subjects.</p>
    </div>
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">👨‍🏫 Manage Teachers</h2>
        <p class="text-sm text-gray-600">Register teachers with employment numbers, departments, photos, and subjects. Login usernames are auto-generated.</p>
    </div>
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">📚 Manage Subjects</h2>
        <p class="text-sm text-gray-600">Add subjects with codes, departments, and key subject flags, then assign them to teachers.</p>
    </div>
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">✅ Approve Results</h2>
        <p class="text-sm text-gray-600">Review grades submitted by teachers and click "Approve All" to lock and publish them for student viewing.</p>
    </div>
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">📈 Performance Analytics</h2>
        <p class="text-sm text-gray-600">Select a class to view student performance graphs based on approved grades — average marks per subject and overall pass/credit/distinction distribution.</p>
    </div>
</div>
@endsection