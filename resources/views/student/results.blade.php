@extends('layouts.app')

@section('title', 'Exam Results')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-semibold text-gray-800">Exam Results</h1>
</div>

<a href="{{ route('student.dashboard') }}" class="text-gray-700 hover:underline mb-4 inline-block">← Go Back</a>

@forelse($resultsByExam as $examId => $grades)
    @php
        $exam = $grades->first()->exam;
        $avg = round($grades->avg('marks'), 1);
        $points = $grades->sum('points');
    @endphp
    <div class="bg-white border border-gray-200 rounded shadow-sm p-6 mb-4">
        <div class="flex justify-between items-center mb-3">
            <h2 class="text-lg font-semibold text-gray-800">{{ $exam->name ?? 'Exam' }}</h2>
            <a href="{{ route('student.slip', ['exam_id' => $examId]) }}"
               class="text-blue-600 hover:underline text-sm">View Result Slip →</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div class="p-3 bg-gray-50 rounded border">
                <div class="text-sm text-gray-500">Average Marks</div>
                <div class="text-xl font-bold text-gray-800">{{ $avg }}%</div>
            </div>
            <div class="p-3 bg-gray-50 rounded border">
                <div class="text-sm text-gray-500">Total MSCE Points</div>
                <div class="text-xl font-bold text-gray-800">{{ $points }}</div>
            </div>
        </div>

        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase">
                <tr>
                    <th class="px-3 py-2">Subject</th>
                    <th class="px-3 py-2">Marks</th>
                    <th class="px-3 py-2">Grade</th>
                    <th class="px-3 py-2">Points</th>
                </tr>
            </thead>
            <tbody>
                @foreach($grades as $grade)
                    <tr class="border-t">
                        <td class="px-3 py-2">{{ $grade->subject->name ?? 'N/A' }}</td>
                        <td class="px-3 py-2">{{ $grade->marks }}%</td>
                        <td class="px-3 py-2">{{ $grade->grade_letter }}</td>
                        <td class="px-3 py-2">{{ $grade->points }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@empty
    <div class="bg-white border border-gray-200 rounded p-6 text-gray-500">
        No exam results recorded yet.
    </div>
@endforelse
@endsection