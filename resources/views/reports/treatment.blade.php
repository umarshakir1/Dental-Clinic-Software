<x-app-layout title="Treatment Report">
<div class="pt-4">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('reports.index') }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">Treatment Report</h2>
        <a href="{{ route('reports.export.treatment', request()->query()) }}"
            class="ml-auto px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium flex items-center gap-2">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>

    <form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-5">
        <div class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Year</label>
                <select name="year" class="border border-gray-300 rounded-lg pl-3 pr-8 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ $year==$y?'selected':'' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Category / Disease</label>
                <select name="disease_id" class="border border-gray-300 rounded-lg pl-3 pr-8 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    <option value="">All Categories</option>
                    @foreach($diseases as $d)
                        <option value="{{ $d->id }}" {{ $diseaseId==$d->id?'selected':'' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">Apply</button>
            </div>
        </div>
    </form>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-blue-500">
            <div class="text-xs text-gray-500 uppercase mb-1">Total Treatments</div>
            <div class="text-2xl font-bold text-gray-800">{{ $treatments->count() }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-purple-500">
            <div class="text-xs text-gray-500 uppercase mb-1">Times Performed ({{ $year }})</div>
            <div class="text-2xl font-bold text-gray-800">{{ $treatments->sum('times_performed') }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-green-500">
            <div class="text-xs text-gray-500 uppercase mb-1">Revenue from Treatments ({{ $year }})</div>
            <div class="text-2xl font-bold text-gray-800">${{ number_format($totalRevenue, 2) }}</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">#</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Treatment</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Category</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">Base Cost</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">Times Performed</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">Unique Patients</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">Revenue</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($treatments as $i => $treatment)
                @php $revenue = $revenueByTreatment[$treatment->id] ?? 0; @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 text-gray-400 text-xs">{{ $i + 1 }}</td>
                    <td class="px-5 py-3">
                        <div class="font-medium text-gray-800">{{ $treatment->name }}</div>
                        @if($treatment->duration_minutes)
                        <div class="text-xs text-gray-400">{{ $treatment->duration_minutes }} min</div>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        @if($treatment->disease)
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-700">
                            {{ $treatment->disease->name }}
                        </span>
                        @else
                        <span class="text-gray-400 text-xs">—</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right text-gray-700">${{ number_format($treatment->cost, 2) }}</td>
                    <td class="px-5 py-3 text-center">
                        <span class="text-lg font-bold {{ $treatment->times_performed > 0 ? 'text-blue-600' : 'text-gray-300' }}">
                            {{ $treatment->times_performed }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-center text-gray-600">{{ $treatment->unique_patients }}</td>
                    <td class="px-5 py-3 text-right font-semibold {{ $revenue > 0 ? 'text-green-600' : 'text-gray-400' }}">
                        ${{ number_format($revenue, 2) }}
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-10 text-center text-gray-400">No treatment data found.</td></tr>
                @endforelse
            </tbody>
            @if($treatments->count() > 0)
            <tfoot class="bg-gray-50 border-t-2 border-gray-200">
                <tr>
                    <td colspan="4" class="px-5 py-3 font-semibold text-gray-600 text-sm">Totals</td>
                    <td class="px-5 py-3 text-center font-bold text-blue-700">{{ $treatments->sum('times_performed') }}</td>
                    <td class="px-5 py-3 text-center font-bold text-gray-700">{{ $treatments->sum('unique_patients') }}</td>
                    <td class="px-5 py-3 text-right font-bold text-green-700">${{ number_format($revenueByTreatment->sum(), 2) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
</x-app-layout>
