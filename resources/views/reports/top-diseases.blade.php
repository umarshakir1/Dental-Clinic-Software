<x-app-layout title="Top Diseases & Treatments">
<div class="pt-4">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('reports.index') }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">Top Diseases & Treatments</h2>
        <a href="{{ route('reports.export.top-diseases') }}"
            class="ml-auto px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium flex items-center gap-2">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        {{-- Top Diseases --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-700 mb-4">Most Common Diseases</h3>
            @forelse($diseases as $i => $disease)
            <div class="flex items-center gap-3 mb-3">
                <span class="h-6 w-6 rounded-full bg-purple-100 text-purple-700 text-xs font-bold flex items-center justify-center">{{ $i+1 }}</span>
                <div class="flex-1">
                    <div class="flex justify-between items-center mb-0.5">
                        <span class="text-sm font-medium text-gray-800">{{ $disease->name }}</span>
                        <span class="text-xs text-gray-500">{{ $disease->patient_count }} patients</span>
                    </div>
                    @php $maxCount = $diseases->max('patient_count') ?: 1; $pct = round($disease->patient_count / $maxCount * 100); @endphp
                    <div class="w-full bg-gray-100 rounded-full h-1.5">
                        <div class="h-1.5 rounded-full bg-purple-500" style="width:{{ $pct }}%"></div>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-gray-400 text-sm">No data available.</p>
            @endforelse
        </div>

        {{-- Top Treatments --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-700 mb-4">Most Performed Treatments</h3>
            @forelse($topTreatments as $i => $treatment)
            <div class="flex items-center gap-3 mb-3">
                <span class="h-6 w-6 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center">{{ $i+1 }}</span>
                <div class="flex-1">
                    <div class="flex justify-between items-center mb-0.5">
                        <div>
                            <span class="text-sm font-medium text-gray-800">{{ $treatment->name }}</span>
                            <span class="text-xs text-gray-400 ml-2">{{ $treatment->disease->name }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-xs text-gray-500">{{ $treatment->patients_count }} times</span>
                            <span class="text-xs text-green-600 ml-2">${{ number_format($treatment->cost,2) }}</span>
                        </div>
                    </div>
                    @php $maxT = $topTreatments->max('patients_count') ?: 1; $pctT = round($treatment->patients_count / $maxT * 100); @endphp
                    <div class="w-full bg-gray-100 rounded-full h-1.5">
                        <div class="h-1.5 rounded-full bg-blue-500" style="width:{{ $pctT }}%"></div>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-gray-400 text-sm">No data available.</p>
            @endforelse
        </div>
    </div>
</div>
</x-app-layout>
