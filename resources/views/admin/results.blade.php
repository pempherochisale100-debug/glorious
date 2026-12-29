@extends('layouts.app')

@section('title', 'Approve Results')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-semibold text-gray-800">Approve Submitted Results</h1>
        <p class="text-gray-500 text-sm">Review teacher submissions before they become official.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:underline text-sm">← Back to Dashboard</a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-sm">{{ session('success') }}</div>
@endif

@forelse($submittedByExam as $examId => $grades)
    <div class="bg-white border border-gray-200 rounded shadow-sm p-6 mb-4">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">{{ $grades->first()->exam->name ?? 'Exam' }}</h2>
                <p class="text-sm text-gray-500">{{ $grades->count() }} marks submitted</p>
            </div>
            <form method="POST" action="{{ route('admin.results.approve', $examId) }}">
                @csrf
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm font-semibold">
                    Approve All
                </button>
            </form>
        </div>

        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase">
                <tr>
                    <th class="px-3 py-2">Student</th>
                    <th class="px-3 py-2">Subject</th>
                    <th class="px-3 py-2">Marks</th>
                    <th class="px-3 py-2">Grade</th>
                    <th class="px-3 py-2">Teacher</th>
                </tr>
            </thead>
            <tbody>
                @foreach($grades as $grade)
                    <tr class="border-t">
                        <td class="px-3 py-2">{{ $grade->student->user->name ?? 'N/A' }}</td>
                        <td class="px-3 py-2">{{ $grade->subject->name ?? 'N/A' }}</td>
                        <td class="px-3 py-2">{{ $grade->marks }}%</td>
                        <td class="px-3 py-2">{{ $grade->grade_letter }}</td>
                        <td class="px-3 py-2">{{ $grade->teacher->name ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@empty
    <div class="bg-white border border-gray-200 rounded p-6 text-center text-gray-500">
        No results have been submitted for approval yet.
    </div>
@endforelse
@endsection