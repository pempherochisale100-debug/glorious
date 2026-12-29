@extends('layouts.app')

@section('title', 'Grade Appeals')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-semibold text-gray-800">Grade Appeals</h1>
</div>

<a href="{{ route('student.dashboard') }}" class="text-gray-700 hover:underline mb-4 inline-block">← Go Back</a>

<div class="bg-white border border-gray-200 rounded shadow-sm p-6">
    <p class="text-gray-600 mb-4 text-sm">
        If you believe a mark was entered incorrectly, you may request a review from your subject teacher or Head of Department (HoD).
    </p>

    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-gray-100 text-gray-600 uppercase">
            <tr>
                <th class="px-3 py-2">Subject</th>
                <th class="px-3 py-2">Exam</th>
                <th class="px-3 py-2">Marks</th>
                <th class="px-3 py-2">Grade</th>
                <th class="px-3 py-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($grades as $grade)
                <tr class="border-t">
                    <td class="px-3 py-2">{{ $grade->subject->name ?? 'N/A' }}</td>
                    <td class="px-3 py-2">{{ $grade->exam->name ?? 'N/A' }}</td>
                    <td class="px-3 py-2">{{ $grade->marks }}%</td>
                    <td class="px-3 py-2">{{ $grade->grade_letter }}</td>
                    <td class="px-3 py-2">
                        <button class="text-blue-600 hover:underline"
                                onclick="alert('Appeal request noted. Please report to your subject teacher for verification.')">
                            Appeal
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-3 py-4 text-center text-gray-500">No recorded marks to appeal.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection