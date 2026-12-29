@extends('layouts.app')

@section('title', 'Teacher Help & Guide')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-semibold text-gray-800">Teacher Help &amp; Guide</h1>
    <p class="text-gray-500 text-sm">How to use the teacher portal for Glorious School MIS.</p>
</div>

<div class="space-y-4">
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">🏠 Dashboard</h2>
        <p class="text-sm text-gray-600">Shows your profile picture, department, and quick access to all teaching modules.</p>
    </div>
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">📝 Capture Marks</h2>
        <p class="text-sm text-gray-600">Choose an exam and view students who still have ungraded subjects. Click "Enter Marks" to record scores. MSCE grading points and letters are calculated automatically.</p>
    </div>
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">📊 Class Results</h2>
        <p class="text-sm text-gray-600">Review overall class performance and submit results to the HoD / Senate.</p>
    </div>
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">👤 My Students</h2>
        <p class="text-sm text-gray-600">Select a class to view only students you teach and see their admission numbers, guardian contacts, and photos.</p>
    </div>
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">✅ Review &amp; Submit Marks</h2>
        <p class="text-sm text-gray-600">For students whose marks you have fully captured, you can review their profile, correct any draft marks, and submit the results to the HoD. Once submitted, marks are locked.</p>
    </div>
</div>
@endsection