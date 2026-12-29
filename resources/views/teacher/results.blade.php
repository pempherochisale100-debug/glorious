@extends('layouts.app')

@section('title', 'Class Results')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-6">Generate Results for HoD Review</h2>
    
    <div class="bg-blue-50 border border-blue-200 text-blue-800 p-4 rounded mb-6">
        Once you have captured all marks, select an exam and subject below to generate a report and submit it to your Head of Department.
    </div>

    <!-- We will build the actual report generation logic here later -->
    <form action="#" method="POST">
        @csrf
        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Select Exam</label>
                <select name="exam_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option>-- Select Exam --</option>
                    <!-- This will be populated by the controller later -->
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Select Your Subject</label>
                <select name="subject_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option>-- Select Subject --</option>
                    <!-- This will be populated by the controller later -->
                </select>
            </div>
        </div>
        
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg transition">
            Generate Report & Submit to HoD
        </button>
    </form>
</div>
@endsection