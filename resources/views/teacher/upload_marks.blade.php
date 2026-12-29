@extends('layouts.app')

@section('title', 'Capture Marks')

@section('content')
<div class="max-w-5xl mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-6">Capture Student Marks</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-6">{{ session('success') }}</div>
    @endif

    <!-- Step 1: Select Exam -->
    <form method="GET" action="{{ route('grades.create') }}" class="mb-8 p-4 bg-gray-50 rounded-lg border border-gray-200">
        <div class="flex items-end gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700">Select Exam</label>
                <select name="exam_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-cyan-500 focus:ring-cyan-500">
                    <option value="">-- Choose Exam --</option>
                    @foreach($exams as $exam)
                        <option value="{{ $exam->id }}" {{ $selectedExamId == $exam->id ? 'selected' : '' }}>
                            {{ $exam->name }} ({{ strtoupper($exam->type) }})
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-gray-800 text-white py-2 px-6 rounded-md hover:bg-gray-900 transition">Load List</button>
        </div>
    </form>

    <!-- Step 2: Student List -->
    @if($selectedExamId)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Admission No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($students as $student)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $student->admission_number }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $student->user->name }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('grades.edit', ['student_id' => $student->id, 'exam_id' => $selectedExamId]) }}" 
                               class="text-cyan-600 hover:text-cyan-900 font-bold">
                                Enter Marks &rarr;
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                            All students have been graded for this exam!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection