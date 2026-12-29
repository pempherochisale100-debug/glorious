@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-semibold text-gray-800">School Administration</h1>
    <p class="text-gray-500 text-sm">Welcome, {{ Auth::user()->name }} ({{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }})</p>
</div>

{{-- Top Summary Tiles (Matching Student Portal style) --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded border border-gray-200 shadow-sm p-4 flex items-center">
        <div class="bg-teal-500 text-white w-14 h-14 flex items-center justify-center rounded mr-4 text-2xl">👨‍🎓</div>
        <div>
            <div class="text-sm font-semibold text-gray-700">Students</div>
            <div class="text-xl font-bold text-gray-900">{{ $totalStudents }}</div>
        </div>
    </div>
    <div class="bg-white rounded border border-gray-200 shadow-sm p-4 flex items-center">
        <div class="bg-blue-600 text-white w-14 h-14 flex items-center justify-center rounded mr-4 text-2xl">👨‍🏫</div>
        <div>
            <div class="text-sm font-semibold text-gray-700">Teachers</div>
            <div class="text-xl font-bold text-gray-900">{{ $totalTeachers }}</div>
        </div>
    </div>
    <div class="bg-white rounded border border-gray-200 shadow-sm p-4 flex items-center">
        <div class="bg-gray-500 text-white w-14 h-14 flex items-center justify-center rounded mr-4 text-2xl">🏫</div>
        <div>
            <div class="text-sm font-semibold text-gray-700">Classes</div>
            <div class="text-xl font-bold text-gray-900">{{ $totalClasses }}</div>
        </div>
    </div>
    <div class="bg-white rounded border border-gray-200 shadow-sm p-4 flex items-center">
        <div class="bg-green-600 text-white w-14 h-14 flex items-center justify-center rounded mr-4 text-2xl">📚</div>
        <div>
            <div class="text-sm font-semibold text-gray-700">Subjects</div>
            <div class="text-xl font-bold text-gray-900">{{ $totalSubjects }}</div>
        </div>
    </div>
    
</div>
<div class="bg-white border border-gray-200 rounded shadow-sm p-6 mb-6">
    <h3 class="font-semibold text-gray-800 mb-3">Quick Management Links</h3>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.students') }}" class="px-4 py-2 bg-teal-600 text-white rounded hover:bg-teal-700 text-sm">Manage Students</a>
        <a href="{{ route('admin.teachers') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">Manage Teachers</a>
        <a href="{{ route('admin.subjects') }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-sm">Manage Subjects</a>
        <a href="{{ route('admin.results') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">Approve Results</a>
        <a href="{{ route('admin.analytics') }}" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 text-sm">Analytics</a>
    </div>
</div>

{{-- Pending Grades Queue --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded border border-gray-200 shadow-sm p-6 flex items-center justify-between">
        <div>
            <div class="text-sm font-semibold text-gray-600">Submitted Marks (Waiting Approval)</div>
            <div class="text-2xl font-bold text-green-700 mt-1">{{ $submittedGrades }}</div>
        </div>
        <a href="{{ route('admin.results') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">Review Queue</a>
    </div>

    <div class="bg-white rounded border border-gray-200 shadow-sm p-6 flex items-center justify-between">
        <div>
            <div class="text-sm font-semibold text-gray-600">Draft Marks (Teachers Capturing)</div>
            <div class="text-2xl font-bold text-yellow-600 mt-1">{{ $draftGrades }}</div>
        </div>
    </div>
</div>

{{-- Recently Registered Students --}}
<div class="bg-white border border-gray-200 rounded shadow-sm p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold text-gray-800">Recently Registered Students</h2>
        <a href="{{ route('admin.students') }}" class="text-blue-600 text-sm hover:underline">Manage All Students →</a>
    </div>

    <table class="w-full text-left border-collapse text-sm">
        <thead class="bg-gray-100 text-gray-600 uppercase">
            <tr>
                <th class="px-4 py-3">Admission No</th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Class</th>
                <th class="px-4 py-3">Fee Balance</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentStudents as $student)
                <tr class="border-t">
                    <td class="px-4 py-3">{{ $student->admission_number }}</td>
                    <td class="px-4 py-3">{{ $student->user->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $student->classroom->name ?? 'N/A' }}</td>
                    <td class="px-4 py-3">MWK {{ number_format($student->fee_balance, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">No students registered yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection