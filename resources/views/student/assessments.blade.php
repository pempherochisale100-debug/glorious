@extends('layouts.app')

@section('title', 'Subject Assessments')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-semibold text-gray-800">Subject Assessments</h1>
</div>

<a href="{{ route('student.dashboard') }}" class="text-gray-700 hover:underline mb-4 inline-block">← Go Back</a>

<form method="GET" action="{{ route('student.assessments') }}" class="mb-4">
    <select name="exam_id" onchange="this.form.submit()" class="border px-3 py-2 rounded">
        @foreach($exams as $exam)
            <option value="{{ $exam->id }}" @selected($selectedExamId == $exam->id)>
                {{ $exam->name }}
            </option>
        @endforeach
    </select>
</form>

<div class="bg-white border border-gray-200 rounded p-6 mb-6">
    <h2 class="text-lg font-medium text-gray-800">
        {{ $selectedExam->name ?? 'Select an Exam' }}
    </h2>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white border rounded shadow-sm p-4 flex items-center">
        <div class="bg-teal-500 text-white w-12 h-12 flex items-center justify-center rounded mr-4 text-xl">📝</div>
        <div>
            <div class="text-sm font-semibold text-gray-700">Subjects Assessed</div>
            <div class="text-xl font-bold text-gray-900">{{ $totalSubjects }}</div>
        </div>
    </div>
    <div class="bg-white border rounded shadow-sm p-4 flex items-center">
        <div class="bg-gray-500 text-white w-12 h-12 flex items-center justify-center rounded mr-4 text-xl">⚖️</div>
        <div>
            <div class="text-sm font-semibold text-gray-700">Average Marks</div>
            <div class="text-xl font-bold text-gray-900">{{ $averageMarks }}%</div>
        </div>
    </div>
    <div class="bg-white border rounded shadow-sm p-4 flex items-center">
        <div class="bg-green-600 text-white w-12 h-12 flex items-center justify-center rounded mr-4 text-xl">🏅</div>
        <div>
            <div class="text-sm font-semibold text-gray-700">Total MSCE Points</div>
            <div class="text-xl font-bold text-gray-900">{{ $totalPoints }}</div>
        </div>
    </div>
</div>

<div class="bg-white border border-gray-200 rounded shadow-sm overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-100 text-gray-600 text-sm uppercase">
            <tr>
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Subject</th>
                <th class="px-4 py-3">Marks (%)</th>
                <th class="px-4 py-3">Grade</th>
                <th class="px-4 py-3">MSCE Points</th>
            </tr>
        </thead>
        <tbody>
            @forelse($grades as $index => $grade)
                <tr class="border-t">
                    <td class="px-4 py-3">{{ $index + 1 }}</td>
                    <td class="px-4 py-3">{{ $grade->subject->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $grade->marks }}%</td>
                    <td class="px-4 py-3">{{ $grade->grade_letter }}</td>
                    <td class="px-4 py-3">{{ $grade->points }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                        No assessment marks recorded for this exam.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection