@extends('layouts.app')

@section('title', 'My Students')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-semibold text-gray-800">My Students</h1>
        <p class="text-gray-500 text-sm">Select a class to view students you teach.</p>
    </div>
    <a href="{{ route('teacher.dashboard') }}" class="text-gray-600 hover:underline text-sm">← Back</a>
</div>

{{-- Class selector --}}
<div class="bg-white border border-gray-200 rounded p-6 mb-6">
    <form method="GET" action="{{ route('teacher.students') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-gray-600 mb-1">Select Class</label>
            <select name="class_id" onchange="this.form.submit()" class="w-full border rounded px-3 py-2" required>
                <option value="">-- Choose Class (e.g. Form 1A) --</option>
                @foreach($classrooms as $class)
                    <option value="{{ $class->id }}" @selected($selectedClassId == $class->id)>
                        {{ $class->name }} ({{ $class->level ?? '' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-600 mb-1">Search by Name / Admission No</label>
            <div class="flex gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="e.g. Pemphero or MUBAS/2026/001" class="w-full border rounded px-3 py-2">
                <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded text-sm font-semibold">Search</button>
            </div>
        </div>
    </form>
</div>

{{-- Students Table --}}
@if($selectedClassId)
    <div class="bg-white border border-gray-200 rounded shadow-sm overflow-hidden">
        <div class="p-4 border-b flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-800">
                Students — {{ optional($classrooms->firstWhere('id', $selectedClassId))->name }}
            </h2>
            <span class="text-xs text-gray-500">Total: {{ $students->total() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-gray-100 text-gray-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">Admission No</th>
                        <th class="px-4 py-3">Photo</th>
                        <th class="px-4 py-3">Student Name</th>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3">Guardian Contact</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr class="border-t">
                            <td class="px-4 py-3 font-medium">{{ $student->admission_number }}</td>
                            <td class="px-4 py-3">
                                @if($student->photo_path)
                                    <img src="{{ asset('storage/' . $student->photo_path) }}" class="w-10 h-10 rounded-full object-cover">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold">
                                        {{ strtoupper(substr($student->user->name ?? 'S', 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $student->user->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3">{{ $student->classroom->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3">
                                <div class="text-sm">{{ $student->guardian_name ?? 'N/A' }}</div>
                                <div class="text-xs text-gray-500">{{ $student->guardian_phone ?? '' }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                No students found in this class.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $students->links() }}</div>
    </div>
@else
    <div class="bg-white border border-gray-200 rounded p-8 text-center text-gray-500">
        Please select a class above (e.g. <strong>Form 1A</strong>) to view your students.
    </div>
@endif
@endsection