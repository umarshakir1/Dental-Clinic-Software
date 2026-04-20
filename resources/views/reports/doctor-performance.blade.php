<x-app-layout title="Doctor Performance">
<div class="pt-4">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('reports.index') }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">Doctor Performance</h2>
        <a href="{{ route('reports.export.doctor-performance', request()->query()) }}"
            class="ml-auto px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium flex items-center gap-2">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>

    <form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-5">
        <div class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Month</label>
                <select name="month" class="border border-gray-300 rounded-lg pl-3 pr-8 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    @foreach(range(1,12) as $m)
                        <option value="{{ $m }}" {{ $month==$m?'selected':'' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Year</label>
                <select name="year" class="border border-gray-300 rounded-lg pl-3 pr-8 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    @foreach(range(now()->year-3, now()->year) as $y)
                        <option value="{{ $y }}" {{ $year==$y?'selected':'' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">Apply</button>
            </div>
        </div>
    </form>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Doctor</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Specialization</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">Total Appts</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">Completed</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">Completion Rate</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">Revenue</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($doctors as $doc)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            @if($doc->profile_image)
                                <img src="{{ Storage::url($doc->profile_image) }}" class="h-8 w-8 rounded-full object-cover">
                            @else
                                <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-semibold text-xs">
                                    {{ strtoupper(substr($doc->user->name,0,1)) }}
                                </div>
                            @endif
                            <div>
                                <div class="font-medium text-gray-800">{{ $doc->user->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-gray-600">{{ $doc->specialization }}</td>
                    <td class="px-5 py-3 text-right text-gray-700">{{ $doc->total_appointments }}</td>
                    <td class="px-5 py-3 text-right text-gray-700">{{ $doc->completed_appointments }}</td>
                    <td class="px-5 py-3 text-right">
                        @php $rate = $doc->total_appointments > 0 ? round($doc->completed_appointments / $doc->total_appointments * 100) : 0; @endphp
                        <div class="flex items-center justify-end gap-2">
                            <div class="w-16 bg-gray-200 rounded-full h-1.5">
                                <div class="h-1.5 rounded-full {{ $rate >= 75 ? 'bg-green-500' : ($rate >= 50 ? 'bg-yellow-500' : 'bg-red-400') }}" style="width:{{ $rate }}%"></div>
                            </div>
                            <span class="text-xs font-medium {{ $rate >= 75 ? 'text-green-600' : ($rate >= 50 ? 'text-yellow-600' : 'text-red-500') }}">{{ $rate }}%</span>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-right font-semibold text-green-700">${{ number_format($doc->revenue,2) }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">No data available.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>
