@extends('layouts.app')

@section('title', 'Manage Subjects')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-semibold text-gray-800">Manage Subjects</h1>
        <p class="text-gray-500 text-sm">Add school subjects and assign them to teachers.</p>
    </div>
    <div class="flex items-center space-x-3">
        <button type="button" onclick="document.getElementById('subjectForm').classList.toggle('hidden')"
                class="bg-teal-600 hover:bg-teal-700 text-green px-4 py-2 rounded font-semibold text-sm shadow-sm">
            + Add New Subject
        </button>
        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:underline text-sm">← Back</a>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-sm">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="bg-red-100 text-red-800 p-3 rounded mb-4 text-sm">
        <ul class="list-disc pl-5">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
    </div>
@endif

{{-- Add Subject Form --}}
<div id="subjectForm" class="hidden bg-white border border-gray-200 rounded p-6 mb-6">
    <h2 class="text-lg font-semibold text-green-800 mb-4">Add New Subject</h2>
    <form method="POST" action="{{ route('admin.subjects.store') }}">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Subject Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Mathematics" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Subject Code (optional)</label>
                <input type="text" name="code" value="{{ old('code') }}" placeholder="e.g. MATH" class="w-full border rounded px-3 py-2">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-600 mb-1">Assign Subject Teacher (optional)</label>
                <select name="teacher_id" class="w-full border rounded px-3 py-2">
                    <option value="">-- None --</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected(old('teacher_id') == $teacher->id)>{{ $teacher->name }} ({{ $teacher->department }})</option>
                    @endforeach
                </select>
            </div>
            <div>
    <label class="block text-sm font-semibold text-gray-600 mb-1">Department</label>
    <select name="department" class="w-full border rounded px-3 py-2" required>
        <option value="">-- Select Department --</option>
        <option value="Sciences"   @selected(old('department') == 'Sciences')>Sciences</option>
        <option value="Humanities" @selected(old('department') == 'Humanities')>Humanities</option>
        <option value="Languages"  @selected(old('department') == 'Languages')>Languages</option>
    </select>
</div>
        </div>

        <div class="flex space-x-3">
            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-green px-5 py-2 rounded font-semibold text-sm">
                Save Subject
            </button>
            <button type="button" onclick="document.getElementById('subjectForm').classList.add('hidden')" class="px-4 py-2 border rounded text-gray-600 text-sm">
                Cancel
            </button>
        </div>
    </form>
</div>

{{-- Subjects Table --}}
<div class="bg-white border border-gray-200 rounded shadow-sm overflow-hidden">
    <div class="p-4 border-b flex justify-between items-center">
        <h2 class="text-lg font-semibold text-gray-800">Subjects List</h2>
        <span class="text-xs text-gray-500">Total: {{ $subjects->total() }}</span>
    </div>
    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-gray-100 text-gray-600 uppercase">
            <tr>
                <th class="px-4 py-3">Subject</th>
                <th class="px-4 py-3">Code</th>
                <th class="px-4 py-3">Teachers</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subjects as $subject)
                <tr class="border-t">
                    <td class="px-4 py-3 font-medium">{{ $subject->name }}</td>
                    <td class="px-4 py-3">{{ $subject->code ?? '—' }}</td>
                    <td class="px-4 py-3">
                        @if($subject->teachers && $subject->teachers->count())
                            {{ $subject->teachers->pluck('name')->join(', ') }}
                        @else
                            <span class="text-gray-400 text-xs">None</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}" onsubmit="return confirm('Remove this subject?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-sm">Remove</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">No subjects added yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $subjects->links() }}</div>
</div>
@endsection