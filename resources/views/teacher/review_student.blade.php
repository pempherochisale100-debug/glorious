@extends('layouts.app')

@section('title', 'Review Student Marks')

@section('content')
<div class="p-6 max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">
                {{ $student->user->name ?? 'N/A' }}
                <span class="text-sm text-gray-500">({{ $student->admission_number }})</span>
            </h2>
            <a href="{{ route('teacher.review', ['exam_id' => $exam->id]) }}" class="text-blue-600">← Back</a>
        </div>

        <div class="bg-gray-100 p-4 rounded mb-6">
            <p><strong>Exam:</strong> {{ $exam->name }}</p>
            <p><strong>Class:</strong> {{ $student->classroom->name ?? 'N/A' }}</p>
            <p><strong>Status:</strong>
                @if($alreadySubmitted)
                    <span class="text-green-600 font-semibold">Submitted to HoD</span>
                @else
                    <span class="text-yellow-600 font-semibold">Draft — editable</span>
                @endif
            </p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b text-gray-500 text-sm uppercase">
                    <th class="py-2">Subject</th>
                    <th class="py-2">Marks</th>
                    <th class="py-2">Grade</th>
                    <th class="py-2">Points</th>
                    <th class="py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($grades as $grade)
                    <tr class="border-b">
                        <td class="py-3">{{ $grade->subject->name ?? 'N/A' }}</td>
                        <td class="py-3">
                            @if($grade->status === 'draft')
                                <form method="POST" action="{{ route('grades.update', $grade) }}" class="flex gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="marks" value="{{ $grade->marks }}"
                                           min="0" max="100" class="w-20 border rounded px-2 py-1">
                                    <button type="submit" class="text-blue-600 hover:underline">Save</button>
                                </form>
                            @else
                                {{ $grade->marks }}
                            @endif
                        </td>
                        <td class="py-3">{{ $grade->grade_letter }}</td>
                        <td class="py-3">{{ $grade->points }}</td>
                        <td class="py-3">
                            @if($grade->was_corrected)
                                <span class="text-xs text-yellow-600">corrected</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection