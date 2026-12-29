@extends('layouts.app')

@section('title', 'Enter Marks')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Entering Marks: {{ $student->user->name }}</h2>
        <a href="{{ route('grades.create', ['exam_id' => $exam->id]) }}" class="text-gray-500 hover:text-gray-800">&larr; Back to list</a>
    </div>

    <div class="bg-gray-100 p-4 rounded mb-6">
        <p><strong>Exam:</strong> {{ $exam->name }}</p>
        <p><strong>Class:</strong> {{ $student->classroom->name }}</p>
    </div>

    @if($subjectsToGrade->isEmpty())
        <div class="bg-yellow-100 text-yellow-700 p-4 rounded">All subjects for this student have been graded.</div>
    @else
        <form action="{{ route('grades.store') }}" method="POST">
            @csrf
            <input type="hidden" name="exam_id" value="{{ $exam->id }}">
            <input type="hidden" name="student_id" value="{{ $student->id }}">

            <table class="min-w-full divide-y divide-gray-200 mb-6">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subject</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Marks (0-100)</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($subjectsToGrade as $subject)
                    <tr>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $subject->name }}</td>
                        <td class="px-6 py-4">
                            <input type="number" name="marks[{{ $subject->id }}]" min="0" max="100" 
                                   class="w-32 rounded-md border-gray-300 shadow-sm focus:border-cyan-500 focus:ring-cyan-500 sm:text-sm"
                                   placeholder="Mark">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="flex justify-end">
                <button type="submit" class="bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 px-6 rounded-lg transition">
                    Submit All Marks
                </button>
            </div>
        </form>
    @endif
</div>
@endsection