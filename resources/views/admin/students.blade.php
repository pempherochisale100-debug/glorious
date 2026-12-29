@extends('layouts.app')

@section('title', 'Manage Students')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-semibold text-gray-800">Manage Students</h1>
        <p class="text-gray-500 text-sm">Select a class to view students, or register a new student.</p>
    </div>
    <div class="flex items-center space-x-3">
        <button type="button" onclick="toggleRegistrationForm()"
                class="bg-teal-600 hover:bg-teal-700 text-green px-4 py-2 rounded font-semibold text-sm shadow-sm">
            + Register New Student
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

{{-- Hidden by default; only opens when button is clicked --}}
<div id="registrationFormCard" class="hidden bg-white border border-gray-200 rounded p-6 mb-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold text-gray-800">Register New Student</h2>
        <button type="button" onclick="toggleRegistrationForm()" class="text-gray-500 hover:text-gray-800 text-sm">✕ Close</button>
    </div>

    <form method="POST" action="{{ route('admin.students.store') }}" enctype="multipart/form-data">
        @csrf

        <h3 class="text-sm font-bold text-teal-700 uppercase mb-2">1. Student Details</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Admission Number (Reg No)</label>
                <input type="text" name="admission_number" value="{{ old('admission_number') }}" placeholder="e.g. MUBAS/2026/001" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Class (Form)</label>
            <select name="class_id" class="w-full border rounded px-3 py-2" required>
                <option value="">-- Select Class --</option>
                @foreach($classrooms as $class)
                    <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>
                        {{ $class->name }} ({{ $class->level }})
                    </option>
                @endforeach
            </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Academic Year</label>
                <input type="text" name="academic_year" value="{{ old('academic_year', date('Y')) }}" placeholder="e.g. 2025/2026" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Gender</label>
                <select name="gender" class="w-full border rounded px-3 py-2">
                    <option value="">-- Select --</option>
                    <option value="Male" @selected(old('gender') == 'Male')>Male</option>
                    <option value="Female" @selected(old('gender') == 'Female')>Female</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">PSLC Number (if exists)</label>
                <input type="text" name="pslc_number" value="{{ old('pslc_number') }}" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">National ID (if exists)</label>
                <input type="text" name="national_id" value="{{ old('national_id') }}" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Fee Balance (MWK)</label>
                <input type="number" step="0.01" name="fee_balance" value="{{ old('fee_balance', 50000) }}" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Profile Picture</label>
                <input type="file" name="photo" accept="image/*" class="w-full border rounded px-3 py-2">
            </div>
        </div>

        <h3 class="text-sm font-bold text-teal-700 uppercase mb-2 mt-6">2. Parent / Guardian Contact Details</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Guardian Full Name</label>
                <input type="text" name="guardian_name" value="{{ old('guardian_name') }}" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Guardian Phone Number (SMS / WhatsApp)</label>
                <input type="text" name="guardian_phone" value="{{ old('guardian_phone') }}" placeholder="+265991234567" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Relationship to Student</label>
                <input type="text" name="guardian_relationship" value="{{ old('guardian_relationship') }}" placeholder="Father / Mother / Uncle / Guardian" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Guardian Email Address</label>
                <input type="email" name="guardian_email" value="{{ old('guardian_email') }}" class="w-full border rounded px-3 py-2">
            </div>
        </div>

        <h3 class="text-sm font-bold text-teal-700 uppercase mb-2 mt-6">3. Subjects Taken</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-2 p-3 border rounded mb-6">
            @foreach($subjects as $subject)
                <label class="flex items-center text-sm text-gray-700">
                    <input type="checkbox" name="subjects[]" value="{{ $subject->id }}" class="mr-2"
                           @checked(in_array($subject->id, old('subjects', [])))>
                    {{ $subject->name }}
                </label>
            @endforeach
        </div>

        <div class="flex space-x-3">
            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-green px-5 py-2 rounded font-semibold text-sm">
                Save &amp; Create Student Account
            </button>
            <button type="button" onclick="toggleRegistrationForm()" class="px-4 py-2 border rounded text-green-600 text-sm">
                Cancel
            </button>
        </div>
    </form>
</div>

{{-- Class Selection / Filter Bar --}}
<div class="bg-white border border-gray-200 rounded p-6 mb-6">
    <form method="GET" action="{{ route('admin.students') }}" class="flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[220px]">
            <label class="block text-sm font-semibold text-gray-600 mb-1">Select Class to View Students</label>
            <select name="class_id" onchange="this.form.submit()" class="w-full border rounded px-3 py-2">
                <option value="">-- Choose Class (e.g. Form 1A) --</option>
                @foreach($classrooms as $class)
                    <option value="{{ $class->id }}" @selected($selectedClassId == $class->id)>
                        {{ $class->name }} ({{ $class->level }})
                    </option>
                @endforeach
            </select>
        </div>
    </form>
</div>

{{-- Student Directory Table (only shown once a class is selected) --}}
@if($selectedClassId)
    <div class="bg-white border border-gray-200 rounded shadow-sm overflow-hidden">
        <div class="p-4 border-b flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-800">
                Registered Students — {{ optional($classrooms->firstWhere('id', $selectedClassId))->name }}
            </h2>
            <span class="text-xs text-gray-500">Total: {{ $students->total() }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-gray-100 text-gray-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">Admission No</th>
                        <th class="px-4 py-3">Photo</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Guardian Contact</th>
                        <th class="px-4 py-3">Fee Balance</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr class="border-t">
                            <td class="px-4 py-3 font-medium">{{ $student->admission_number }}</td>
                            <td class="px-4 py-3">
                                @if($student->photo_path)
                                    <img src="{{ asset('storage/' . $student->photo_path) }}"
                                        alt="{{ $student->user->name ?? 'Student' }}"
                                        style="width: 44px; height: 44px; border-radius: 9999px; object-fit: cover; display: block;">
                                @else
                                    <div style="width: 44px; height: 44px; border-radius: 9999px; background-color: #e5e7eb; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #4b5563;">
                                        {{ strtoupper(substr($student->user->name ?? 'S', 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $student->user->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3">
                                <div class="text-sm">{{ $student->guardian_name ?? 'N/A' }}</div>
                                <div class="text-xs text-gray-500">{{ $student->guardian_phone ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3">MWK {{ number_format($student->fee_balance, 2) }}</td>
<td class="px-4 py-3 whitespace-nowrap">
    <button type="button"
            onclick="openEditStudent({{ $student->id }})"
            style="color: #2563eb; text-decoration: underline; margin-right: 12px; font-size: 14px;">
        Edit
    </button>

    <form method="POST" action="{{ route('admin.students.destroy', $student) }}" onsubmit="return confirm('Remove this student?');" style="display: inline;">
        @csrf
        @method('DELETE')
        <button type="submit" style="color: #dc2626; text-decoration: underline; font-size: 14px;">Remove</button>
    </form>
</td>
    <button type="button"
            onclick="openEditStudent({{ $student->id }})"
            class="text-green-600 hover:underline text-sm">
        Edit
    </button>

    <form method="POST" action="{{ route('admin.students.destroy', $student) }}" onsubmit="return confirm('Remove this student?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-red-600 hover:underline text-sm">Remove</button>
    </form>
</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">No students in this class yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $students->links() }}</div>
    </div>
@else
    <div class="bg-white border border-gray-200 rounded p-8 text-center text-gray-500">
        Please select a class above (e.g. <strong>Form 1A</strong>) to view the students in that class.
    </div>
@endif

<script>
    function toggleRegistrationForm() {
        const card = document.getElementById('registrationFormCard');
        card.classList.toggle('hidden');
        if (!card.classList.contains('hidden')) {
            card.scrollIntoView({ behavior: 'smooth' });
        }
    }
</script>

{{-- Edit Student Modals --}}
@foreach($students as $student)
    <div id="editStudentModal-{{ $student->id }}"
         class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-lg max-w-3xl w-full p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">
                    Edit Student — {{ $student->user->name ?? $student->admission_number }}
                </h3>
                <button type="button" onclick="closeEditStudent({{ $student->id }})" class="text-gray-500 hover:text-gray-800">✕</button>
            </div>

            <form method="POST" action="{{ route('admin.students.update', $student) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <h4 class="text-sm font-bold text-teal-700 uppercase mb-2">1. Student Details</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Full Name</label>
                        <input type="text" name="name" value="{{ $student->user->name ?? '' }}" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Admission Number</label>
                        <input type="text" value="{{ $student->admission_number }}" disabled class="w-full border rounded px-3 py-2 bg-gray-100 text-gray-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Class (Form)</label>
                        <select name="class_id" class="w-full border rounded px-3 py-2" required>
                            @foreach($classrooms as $class)
                                <option value="{{ $class->id }}" @selected($student->class_id == $class->id)>
                                    {{ $class->name }} ({{ $class->level }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Academic Year</label>
                        <input type="text" name="academic_year" value="{{ $student->academic_year }}" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Date of Birth</label>
                        <input type="date" name="date_of_birth" value="{{ $student->date_of_birth }}" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Gender</label>
                        <select name="gender" class="w-full border rounded px-3 py-2">
                            <option value="Male"   @selected($student->gender == 'Male')>Male</option>
                            <option value="Female" @selected($student->gender == 'Female')>Female</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">PSLC Number</label>
                        <input type="text" name="pslc_number" value="{{ $student->pslc_number }}" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">National ID</label>
                        <input type="text" name="national_id" value="{{ $student->national_id }}" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Fee Balance (MWK)</label>
                        <input type="number" step="0.01" name="fee_balance" value="{{ $student->fee_balance }}" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Update Photo (optional)</label>
                        <input type="file" name="photo" accept="image/*" class="w-full border rounded px-3 py-2">
                    </div>
                </div>

                <h4 class="text-sm font-bold text-teal-700 uppercase mb-2 mt-4">2. Parent / Guardian Contact</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Guardian Full Name</label>
                        <input type="text" name="guardian_name" value="{{ $student->guardian_name }}" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Guardian Phone</label>
                        <input type="text" name="guardian_phone" value="{{ $student->guardian_phone }}" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Relationship</label>
                        <input type="text" name="guardian_relationship" value="{{ $student->guardian_relationship }}" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Guardian Email</label>
                        <input type="email" name="guardian_email" value="{{ $student->guardian_email }}" class="w-full border rounded px-3 py-2">
                    </div>
                </div>

                <h4 class="text-sm font-bold text-teal-700 uppercase mb-2 mt-4">3. Subjects Taken</h4>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2 p-3 border rounded mb-6">
                    @php
                        $studentSubjectIds = $student->subjects->pluck('id')->toArray();
                    @endphp
                    @foreach($subjects as $subject)
                        <label class="flex items-center text-sm text-gray-700">
                            <input type="checkbox" name="subjects[]" value="{{ $subject->id }}" class="mr-2"
                                   @checked(in_array($subject->id, $studentSubjectIds))>
                            {{ $subject->name }}
                        </label>
                    @endforeach
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeEditStudent({{ $student->id }})" class="px-4 py-2 border rounded text-red-600 text-sm">Cancel</button>
                    <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-green px-5 py-2 rounded font-semibold text-sm">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

<script>
    function openEditStudent(id) {
        document.getElementById('editStudentModal-' + id).classList.remove('hidden');
    }
    function closeEditStudent(id) {
        document.getElementById('editStudentModal-' + id).classList.add('hidden');
    }
</script>


@endsection