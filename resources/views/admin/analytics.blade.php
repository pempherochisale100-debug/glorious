@extends('layouts.app')

@section('title', 'Performance Analytics')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-semibold text-gray-800">Performance Analytics</h1>
        <p class="text-gray-500 text-sm">Graphs are generated from <strong>approved grades only</strong>.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:underline text-sm">← Back</a>
</div>

{{-- Class Filter --}}
<div class="bg-white border border-gray-200 rounded p-6 mb-6">
    <form method="GET" action="{{ route('admin.analytics') }}">
        <label class="block text-sm font-semibold text-gray-600 mb-1">Select Class</label>
        <select name="class_id" onchange="this.form.submit()" class="w-full md:w-1/3 border rounded px-3 py-2" required>
            <option value="">-- Choose Class --</option>
            @foreach($classrooms as $class)
                <option value="{{ $class->id }}" @selected($selectedClassId == $class->id)>
                    {{ $class->name }} ({{ $class->level }})
                </option>
            @endforeach
        </select>
    </form>
</div>

@if($selectedClassId && $charts['totalGrades'] > 0)
    {{-- Summary Tiles --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white border rounded p-4">
            <div class="text-sm text-gray-500">Approved Grades Count</div>
            <div class="text-2xl font-bold text-gray-800">{{ $charts['totalGrades'] }}</div>
        </div>
        <div class="bg-white border rounded p-4">
            <div class="text-sm text-gray-500">Overall Class Average</div>
            <div class="text-2xl font-bold text-teal-700">{{ $charts['classAverage'] }}%</div>
        </div>
        <div class="bg-white border rounded p-4">
            <div class="text-sm text-gray-500">Distinction / Credit</div>
            <div class="text-2xl font-bold text-green-700">
                {{ $charts['gradeDistribution']['Distinction'] }} / {{ $charts['gradeDistribution']['Credit'] }}
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Subject Averages Chart --}}
        <div class="bg-white border rounded p-6">
            <h2 class="font-semibold text-gray-800 mb-4">Average Marks by Subject</h2>
            <canvas id="subjectChart" height="220"></canvas>
        </div>

        {{-- Grade Distribution Chart --}}
        <div class="bg-white border rounded p-6">
            <h2 class="font-semibold text-gray-800 mb-4">Grade Distribution (MSCE)</h2>
            <canvas id="distributionChart" height="220"></canvas>
        </div>
    </div>

    {{-- Per Student Averages Chart --}}
    <div class="bg-white border rounded p-6 mt-6">
        <h2 class="font-semibold text-gray-800 mb-4">Student Average Marks</h2>
        <canvas id="studentChart" height="120"></canvas>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        const subjectLabels = @json(array_keys($charts['subjectAverages']));
        const subjectData   = @json(array_values($charts['subjectAverages']));

        new Chart(document.getElementById('subjectChart'), {
            type: 'bar',
            data: {
                labels: subjectLabels,
                datasets: [{
                    label: 'Average Marks (%)',
                    data: subjectData,
                    backgroundColor: 'rgba(20, 184, 166, 0.7)',
                    borderColor: 'rgba(20, 184, 166, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: { y: { beginAtZero: true, max: 100 } }
            }
        });

        const distLabels = @json(array_keys($charts['gradeDistribution']));
        const distData   = @json(array_values($charts['gradeDistribution']));

        new Chart(document.getElementById('distributionChart'), {
            type: 'doughnut',
            data: {
                labels: distLabels,
                datasets: [{
                    data: distData,
                    backgroundColor: ['#16a34a', '#2563eb', '#f59e0b', '#dc2626']
                }]
            }
        });

        const studentLabels = @json(array_keys($charts['studentAverages']));
        const studentData   = @json(array_values($charts['studentAverages']));

        new Chart(document.getElementById('studentChart'), {
            type: 'bar',
            data: {
                labels: studentLabels,
                datasets: [{
                    label: 'Average (%)',
                    data: studentData,
                    backgroundColor: 'rgba(37, 99, 235, 0.7)'
                }]
            },
            options: {
                indexAxis: 'y',
                scales: { x: { beginAtZero: true, max: 100 } }
            }
        });
    </script>
@elseif($selectedClassId)
    <div class="bg-white border border-gray-200 rounded p-8 text-center text-gray-500">
        No <strong>approved</strong> grades found for this class yet. Approve results under <strong>Approve Results</strong> first.
    </div>
@else
    <div class="bg-white border border-gray-200 rounded p-8 text-center text-gray-500">
        Please select a class above to view its performance graphs.
    </div>
@endif
@endsection