@extends('layouts.app')

@section('title', 'Manage Teachers')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-semibold text-gray-800">Manage Teachers</h1>
        <p class="text-gray-500 text-sm">Register teachers, upload profile photos, and assign subjects.</p>
    </div>
    <div class="flex items-center gap-3">
        <button type="button" onclick="document.getElementById('teacherForm').classList.toggle('hidden')"
                class="bg-teal-600 hover:bg-teal-700 text-green px-4 py-2 rounded font-semibold text-sm shadow-sm">
            + Register New Teacher
        </button>
        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:underline text-sm">← Back</a>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-sm">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="bg-red-100 text-red-800 p-3 rounded mb-4 text-sm">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
        </ul>
    </div>
@endif

{{-- Hidden Registration Form --}}
<div id="teacherForm" class="hidden bg-white border border-gray-200 rounded p-6 mb-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold text-gray-800">Register New Teacher</h2>
        <button type="button" onclick="document.getElementById('teacherForm').classList.add('hidden')" class="text-gray-500 hover:text-gray-800 text-sm">✕ Close</button>
    </div>

    <form method="POST" action="{{ route('admin.teachers.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Employment Number</label>
                <input type="text" name="employment_number" value="{{ old('employment_number') }}" placeholder="e.g. TCH001" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Department</label>
                <select name="department" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Select Department --</option>
                    <option value="Sciences" @selected(old('department') == 'Sciences')>Sciences</option>
                    <option value="Humanities" @selected(old('department') == 'Humanities')>Humanities</option>
                    <option value="Languages" @selected(old('department') == 'Languages')>Languages</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Profile Picture</label>
                <input type="file" name="photo" accept="image/*" class="w-full border rounded px-3 py-2">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-600 mb-2">Subjects Taught</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 p-3 border rounded">
                @foreach($subjects as $subject)
                    <label class="flex items-center text-sm text-gray-700">
                        <input type="checkbox" name="subjects[]" value="{{ $subject->id }}" class="mr-2">
                        {{ $subject->name }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex space-x-3">
            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded font-semibold text-sm">Save Teacher</button>
            <button type="button" onclick="document.getElementById('teacherForm').classList.add('hidden')" class="px-4 py-2 border rounded text-gray-600 text-sm">Cancel</button>
        </div>
    </form>
</div>

{{-- Teachers Table --}}
<div class="bg-white border border-gray-200 rounded shadow-sm overflow-hidden">
    <div class="p-4 border-b flex justify-between items-center">
        <h2 class="text-lg font-semibold text-gray-800">Registered Teachers</h2>
        <span class="text-xs text-gray-500">Total: {{ $teachers->total() }}</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase">
                <tr>
                    <th class="px-4 py-3">Photo</th>
                    <th class="px-4 py-3">Emp No</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Login Username</th>
                    <th class="px-4 py-3">Department</th>
                    <th class="px-4 py-3">Subjects</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teachers as $teacher)
                    <tr class="border-t">
                        <td class="px-4 py-3">
                            @if($teacher->photo_path)
                                <img src="{{ asset('storage/' . $teacher->photo_path) }}" alt="{{ $teacher->name }}"
                                     style="width: 44px; height: 44px; border-radius: 9999px; object-fit: cover; display: block;">
                            @else
                                <div style="width: 44px; height: 44px; border-radius: 9999px; background-color: #e5e7eb; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #4b5563;">
                                    {{ strtoupper(substr($teacher->name, 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $teacher->employment_number ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $teacher->name }}</td>
                        <td class="px-4 py-3 text-blue-700">{{ $teacher->email }}</td>
                        <td class="px-4 py-3">{{ $teacher->department ?? 'N/A' }}</td>
                        <td class="px-4 py-3">
                            @if($teacher->teachingSubjects && $teacher->teachingSubjects->count())
                                <div class="flex flex-wrap gap-1">
                                    @foreach($teacher->teachingSubjects as $subj)
                                        <span class="px-2 py-0.5 bg-teal-50 text-teal-800 border border-teal-200 rounded text-xs">{{ $subj->name }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-400 text-xs">None</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <button type="button" onclick="openEditTeacher({{ $teacher->id }})" class="text-blue-600 hover:underline text-sm mr-3">Edit</button>
                            <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" onsubmit="return confirm('Remove this teacher?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-sm">Remove</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No teachers registered yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $teachers->links() }}</div>
</div>

{{-- Edit Teacher Modals --}}
@foreach($teachers as $teacher)
    <div id="editTeacherModal-{{ $teacher->id }}" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-lg max-w-2xl w-full p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Edit Teacher — {{ $teacher->name }}</h3>
                <button type="button" onclick="closeEditTeacher({{ $teacher->id }})" class="text-gray-500 hover:text-gray-800">✕</button>
            </div>

            <form method="POST" action="{{ route('admin.teachers.update', $teacher) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Full Name</label>
                        <input type="text" name="name" value="{{ $teacher->name }}" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Employment Number</label>
                        <input type="text" name="employment_number" value="{{ $teacher->employment_number }}" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Department</label>
                        <select name="department" class="w-full border rounded px-3 py-2" required>
                            <option value="Sciences" @selected($teacher->department == 'Sciences')>Sciences</option>
                            <option value="Humanities" @selected($teacher->department == 'Humanities')>Humanities</option>
                            <option value="Languages" @selected($teacher->department == 'Languages')>Languages</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Update Photo (optional)</label>
                        <input type="file" name="photo" accept="image/*" class="w-full border rounded px-3 py-2">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-600 mb-2">Subjects Taught</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-2 p-3 border rounded">
                        @php $assignedIds = $teacher->teachingSubjects->pluck('id')->toArray(); @endphp
                        @foreach($subjects as $subject)
                            <label class="flex items-center text-sm text-gray-700">
                                <input type="checkbox" name="subjects[]" value="{{ $subject->id }}" class="mr-2"
                                       @checked(in_array($subject->id, $assignedIds))>
                                {{ $subject->name }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeEditTeacher({{ $teacher->id }})" class="px-4 py-2 border rounded text-gray-600 text-sm">Cancel</button>
                    <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded font-semibold text-sm">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

<script>
    function openEditTeacher(id) {
        document.getElementById('editTeacherModal-' + id).classList.remove('hidden');
    }
    function closeEditTeacher(id) {
        document.getElementById('editTeacherModal-' + id).classList.add('hidden');
    }
</script>
@endsection