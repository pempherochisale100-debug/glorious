@extends('layouts.app')

@section('title', 'School Fees')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-semibold text-gray-800">School Fees</h1>
</div>

<a href="{{ route('student.dashboard') }}" class="text-gray-700 hover:underline mb-4 inline-block">← Go Back</a>

<div class="bg-white border border-gray-200 rounded p-6 mb-6">
    <h2 class="text-lg font-medium text-gray-800 mb-2">Student Account</h2>
    <p class="text-gray-600">Admission Number: <strong>{{ $student->admission_number }}</strong></p>
    <p class="text-gray-600">Class: <strong>{{ $student->classroom->name ?? 'N/A' }}</strong></p>
</div>

<div class="bg-white border border-gray-200 rounded shadow-sm p-6">
    <div class="flex items-center justify-between border-b pb-4 mb-4">
        <div>
            <div class="text-sm font-semibold text-gray-600 uppercase">Outstanding Balance</div>
            <div class="text-2xl font-bold text-yellow-700">
                MWK {{ number_format($student->fee_balance ?? 50000, 2) }}
            </div>
        </div>
        <div class="bg-teal-500 text-white w-14 h-14 flex items-center justify-center rounded text-2xl">💳</div>
    </div>

    <p class="text-gray-500 text-sm">
        Please settle your school fees balance at the bursar's office. All payments must be receipted before the end of the term.
    </p>
</div>
@endsection