<x-app-layout title="Reports">
<div class="pt-4">
    <h2 class="text-xl font-bold text-gray-800 mb-6">Reports & Analytics</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('reports.revenue') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition-shadow group">
            <div class="h-12 w-12 rounded-xl bg-green-100 flex items-center justify-center text-green-600 text-2xl mb-4 group-hover:bg-green-600 group-hover:text-white transition-colors">
                <i class="fas fa-chart-line"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-1">Revenue Report</h3>
            <p class="text-sm text-gray-500">Daily & monthly revenue breakdown, payment methods, totals.</p>
        </a>
        <a href="{{ route('reports.doctor-performance') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition-shadow group">
            <div class="h-12 w-12 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600 text-2xl mb-4 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                <i class="fas fa-user-md"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-1">Doctor Performance</h3>
            <p class="text-sm text-gray-500">Appointments per doctor, completion rate, revenue generated.</p>
        </a>
        <a href="{{ route('reports.top-diseases') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition-shadow group">
            <div class="h-12 w-12 rounded-xl bg-purple-100 flex items-center justify-center text-purple-600 text-2xl mb-4 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                <i class="fas fa-virus"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-1">Top Diseases & Treatments</h3>
            <p class="text-sm text-gray-500">Most common diseases and most performed treatments.</p>
        </a>
        <a href="{{ route('reports.patient-visits') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition-shadow group">
            <div class="h-12 w-12 rounded-xl bg-teal-100 flex items-center justify-center text-teal-600 text-2xl mb-4 group-hover:bg-teal-600 group-hover:text-white transition-colors">
                <i class="fas fa-user-injured"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-1">Patient Visit Report</h3>
            <p class="text-sm text-gray-500">Per-patient visit frequency, completion rates and last visit date.</p>
        </a>
        <a href="{{ route('reports.treatment') }}" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition-shadow group">
            <div class="h-12 w-12 rounded-xl bg-orange-100 flex items-center justify-center text-orange-600 text-2xl mb-4 group-hover:bg-orange-600 group-hover:text-white transition-colors">
                <i class="fas fa-tooth"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-1">Treatment Report</h3>
            <p class="text-sm text-gray-500">Treatment frequency, unique patients, and revenue per treatment type.</p>
        </a>
    </div>
</div>
</x-app-layout>
