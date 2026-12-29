@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-semibold text-gray-800">Home</h1>
</div>

<div class="bg-white rounded border border-gray-200 shadow-sm p-6 mb-6">
    <h2 class="text-xl font-semibold text-gray-800">
        Welcome, {{ $student->user->name ?? Auth::user()->name }}
    </h2>
    <p class="text-gray-600 mt-2">
        Your Admission Number: <strong>{{ $student->admission_number }}</strong>
    </p>
    <p class="text-gray-600">
        Class: <strong>{{ $student->classroom->name ?? 'N/A' }}</strong>
    </p>

    <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded text-yellow-800">
        <strong>School Fees Balance:</strong> MWK {{ number_format($student->fee_balance ?? 50000, 2) }}
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded border border-gray-200 shadow-sm flex items-center p-4">
        <div class="bg-teal-500 text-white w-14 h-14 flex items-center justify-center rounded mr-4 text-2xl">📝</div>
        <div>
            <div class="text-sm font-semibold text-gray-700">Subjects Taken</div>
            <div class="text-xl font-bold text-gray-900">{{ $student->subjects->count() }}</div>
        </div>
    </div>

    <div class="bg-white rounded border border-gray-200 shadow-sm flex items-center p-4">
        <div class="bg-gray-500 text-white w-14 h-14 flex items-center justify-center rounded mr-4 text-2xl">⚖️</div>
        <div>
            <div class="text-sm font-semibold text-gray-700">Latest Exam</div>
            <div class="text-xl font-bold text-gray-900">{{ $latestExam->name ?? 'N/A' }}</div>
        </div>
    </div>

    <div class="bg-white rounded border border-gray-200 shadow-sm flex items-center p-4">
        <div class="bg-green-600 text-white w-14 h-14 flex items-center justify-center rounded mr-4 text-2xl">🏫</div>
        <div>
            <div class="text-sm font-semibold text-gray-700">Class</div>
            <div class="text-xl font-bold text-gray-900">{{ $student->classroom->name ?? 'N/A' }}</div>
        </div>
    </div>
</div>

<div class="bg-white rounded border border-gray-200 shadow-sm p-4">
    <h3 class="font-semibold text-gray-800 mb-3">Quick Links</h3>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('student.assessments') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">View Assessments</a>
        <a href="{{ route('student.results') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Exam Results</a>
        <a href="{{ route('student.slip') }}" class="px-4 py-2 bg-gray-700 text-white rounded hover:bg-gray-800">Result Slip</a>
        <a href="{{ route('student.appeals') }}" class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">Grade Appeals</a>
    </div>
</div>
@endsection