@extends('layouts.app')

@section('title', 'Review & Submit Marks')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Students With Captured Marks</h2>

        <form method="GET" action="{{ route('teacher.review') }}" class="flex gap-2 mb-6">
            <select name="exam_id" class="flex-1 border rounded px-3 py-2">
                <option value="">-- Choose Exam --</option>
                @foreach($exams as $exam)
                    <option value="{{ $exam->id }}" @selected($selectedExamId == $exam->id)>
                        {{ $exam->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded">Load List</button>
        </form>

        @if($students->isNotEmpty())
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b text-gray-500 text-sm uppercase">
                        <th class="py-2">Admission No</th>
                        <th class="py-2">Student Name</th>
                        <th class="py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        <tr class="border-b">
                            <td class="py-3">{{ $student->admission_number }}</td>
                            <td class="py-3">{{ $student->user->name ?? 'N/A' }}</td>
                            <td class="py-3">
                                <a href="{{ route('teacher.review.student', [$student->id, $selectedExamId]) }}"
                                   class="text-blue-600 hover:underline">View / Correct →</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <form method="POST" action="{{ route('teacher.submit', $selectedExamId) }}" class="mt-6">
                @csrf
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded"
                        onclick="return confirm('Submit these results to the HoD? You won\'t be able to edit them afterwards.')">
                    Submit Results to HoD
                </button>
            </form>
        @elseif($selectedExamId)
            <p class="text-gray-500">No fully-graded students for this exam yet.</p>
        @endif
    </div>
</div>
@endsection