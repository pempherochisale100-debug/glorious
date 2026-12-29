@extends('layouts.app')

@section('title', 'Result Slip')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <h1 class="text-2xl font-semibold text-gray-800">Result Slip</h1>
    <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Print Slip</button>
</div>

<a href="{{ route('student.dashboard') }}" class="text-gray-700 hover:underline mb-4 inline-block">← Go Back</a>

<form method="GET" action="{{ route('student.slip') }}" class="mb-4">
    <select name="exam_id" onchange="this.form.submit()" class="border px-3 py-2 rounded">
        @foreach($exams as $exam)
            <option value="{{ $exam->id }}" @selected($selectedExamId == $exam->id)>
                {{ $exam->name }}
            </option>
        @endforeach
    </select>
</form>

<div class="bg-white border border-gray-300 rounded p-8 max-w-3xl mx-auto">
    <div class="text-center border-b pb-4 mb-6">
        <h2 class="text-2xl font-bold text-gray-800">GLORIOUS SCHOOL</h2>
        <p class="text-gray-600">MSCE Terminal Result Slip</p>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
        <div>
            <p class="text-gray-500">Student Name</p>
            <p class="font-semibold">{{ $student->user->name ?? Auth::user()->name }}</p>
        </div>
        <div>
            <p class="text-gray-500">Admission Number</p>
            <p class="font-semibold">{{ $student->admission_number }}</p>
        </div>
        <div>
            <p class="text-gray-500">Class</p>
            <p class="font-semibold">{{ $student->classroom->name ?? 'N/A' }}</p>
        </div>
        <div>
            <p class="text-gray-500">Examination</p>
            <p class="font-semibold">{{ $selectedExam->name ?? 'N/A' }}</p>
        </div>
    </div>

    <table class="w-full text-left border-collapse text-sm mb-6">
        <thead class="bg-gray-100 text-gray-600 uppercase">
            <tr>
                <th class="px-3 py-2 border">Subject</th>
                <th class="px-3 py-2 border">Marks (%)</th>
                <th class="px-3 py-2 border">Grade</th>
                <th class="px-3 py-2 border">MSCE Points</th>
            </tr>
        </thead>
        <tbody>
            @forelse($grades as $grade)
                <tr>
                    <td class="px-3 py-2 border">{{ $grade->subject->name ?? 'N/A' }}</td>
                    <td class="px-3 py-2 border">{{ $grade->marks }}%</td>
                    <td class="px-3 py-2 border">{{ $grade->grade_letter }}</td>
                    <td class="px-3 py-2 border">{{ $grade->points }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-3 py-4 text-center text-gray-500">No results available for this exam.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="grid grid-cols-2 gap-4 text-sm border-t pt-4">
        <div>
            <p class="text-gray-500">Average Marks</p>
            <p class="font-bold text-lg">{{ $averageMarks }}%</p>
        </div>
        <div>
            <p class="text-gray-500">Total MSCE Points</p>
            <p class="font-bold text-lg">{{ $totalPoints }}</p>
        </div>
    </div>

    <div class="mt-8 text-xs text-gray-500 text-center">
        This slip is computer-generated and is valid without a signature.
    </div>
</div>
@endsection