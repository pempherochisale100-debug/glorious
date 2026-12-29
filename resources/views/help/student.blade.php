@extends('layouts.app')

@section('title', 'Student Help & Guide')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-semibold text-gray-800">Student Help &amp; Guide</h1>
    <p class="text-gray-500 text-sm">How to use your Glorious School MIS student portal.</p>
</div>

<div class="space-y-4">
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">🏠 Home</h2>
        <p class="text-sm text-gray-600">Shows your admission number, class, school fees balance, and quick links to key sections.</p>
    </div>
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">👤 Profile</h2>
        <p class="text-sm text-gray-600">View your registration details (name, admission number, gender, DOB, guardian info, photo). You can only change your login email/username and password here.</p>
    </div>
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">💳 School Fees</h2>
        <p class="text-sm text-gray-600">View your current outstanding fees balance in MWK. Contact the bursar's office to settle payments.</p>
    </div>
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">📝 Assessments</h2>
        <p class="text-sm text-gray-600">See your subject marks, letter grades, and MSCE points for each exam. Select an exam from the dropdown.</p>
    </div>
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">🌐 Exam Results &amp; Result Slip</h2>
        <p class="text-sm text-gray-600">View a summary of results by exam term and print an official MSCE terminal result slip.</p>
    </div>
    <div class="bg-white border border-gray-200 rounded p-6">
        <h2 class="font-semibold text-gray-800 mb-2">📣 Grade Appeals</h2>
        <p class="text-sm text-gray-600">If you believe a mark was entered incorrectly, request a review from your subject teacher or HoD.</p>
    </div>
</div>
@endsection